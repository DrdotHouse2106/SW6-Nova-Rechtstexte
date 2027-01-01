<?php declare(strict_types=1);

namespace Nova\Rechtstexte\Subscriber;

use Dompdf\Dompdf;
use Dompdf\Options;
use Psr\Log\LoggerInterface;
use Shopware\Core\Content\MailTemplate\Service\Event\MailBeforeValidateEvent;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\SalesChannel\Context\AbstractSalesChannelContextFactory;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Hängt Widerrufsbelehrung (mit Muster-Formular) und AGB des Verkaufskanals als PDF an die Bestellbestätigung
 * (§ 312f Abs. 2 BGB: dauerhafter Datenträger). Die Texte kommen aus den aktuellen Vorlagen des Plugins.
 *
 * Nur wenn ALLE PDFs erzeugt sind, werden sie angehängt und die Mailvorlage erhält novaRechtstexteAnhang = true.
 * Sonst geht die Mail ohne Anhang raus; eine Mailvorlage mit
 * {% if not (novaRechtstexteAnhang ?? false) %}…Volltext…{% endif %} enthält die Texte dann selbst.
 */
class LegalMailSubscriber implements EventSubscriberInterface
{
    private const CONFIG = 'NovaRechtstexte.config.';

    public function __construct(
        private readonly SystemConfigService $config,
        private readonly LegalPlaceholderSubscriber $legal,
        private readonly AbstractSalesChannelContextFactory $contextFactory,
        private readonly CacheInterface $cache,
        private readonly LoggerInterface $logger,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [MailBeforeValidateEvent::class => 'onMailBeforeValidate'];
    }

    public function onMailBeforeValidate(MailBeforeValidateEvent $event): void
    {
        if (($event->getTemplateData()['eventName'] ?? null) !== 'checkout.order.placed') {
            return;
        }

        $data = $event->getData();
        $scId = $data['salesChannelId'] ?? null;
        if (!\is_string($scId) || !Uuid::isValid($scId)) {
            return;
        }

        // Ein Fehler hier darf nie die Bestellbestätigung verhindern
        try {
            if (!$this->config->getBool(self::CONFIG . 'mailAttachments', $scId)) {
                return;
            }

            $attachments = $this->build($scId);
        } catch (\Throwable $e) {
            $this->logger->error('Nova Rechtstexte: PDF-Anhänge der Bestellbestätigung nicht erzeugt, Mail geht ohne sie raus', [
                'salesChannelId' => $scId,
                'error' => $e->getMessage(),
            ]);

            return;
        }

        $event->addData('binAttachments', array_merge(array_values($data['binAttachments'] ?? []), $attachments));
        $event->addTemplateData('novaRechtstexteAnhang', true);
    }

    /**
     * @return list<array{content: string, fileName: string, mimeType: string}>
     */
    private function build(string $scId): array
    {
        $context = $this->contextFactory->create(Uuid::randomHex(), $scId);
        $domain = $context->getSalesChannel()->getDomains()?->first();
        if ($domain === null) {
            throw new \RuntimeException('Verkaufskanal ohne Domain');
        }

        $documents = ['Widerruf Waren' => 'Widerrufsbelehrung.pdf'];
        if ($this->config->getBool(self::CONFIG . 'mailAttachServices', $scId)) {
            $documents = [
                'Widerruf Waren' => 'Widerrufsbelehrung-Waren.pdf',
                'Widerruf Dienstleistungen' => 'Widerrufsbelehrung-Dienstleistungen.pdf',
            ];
        }
        $documents['AGB'] = 'AGB.pdf';

        $attachments = [];
        foreach ($documents as $template => $fileName) {
            $attachments[] = [
                'content' => $this->pdf($this->legal->renderTemplate($template, $context, $domain->getUrl())),
                'fileName' => $fileName,
                'mimeType' => 'application/pdf',
            ];
        }

        return $attachments;
    }

    /** Gleicher Text = gleiches PDF: nur bei geändertem Text neu erzeugen */
    private function pdf(string $content): string
    {
        $html = '<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><style>'
            . '@page { margin: 20mm 18mm; } body { font-family: Helvetica, sans-serif; font-size: 10pt; line-height: 1.4; }'
            . 'h2 { font-size: 15pt; } h3 { font-size: 12pt; } h4 { font-size: 10.5pt; } h2, h3, h4 { page-break-after: avoid; margin: 12pt 0 4pt; }'
            . 'p { margin: 0 0 6pt; } ul, ol { margin: 0 0 6pt; } a { color: #000; }'
            . '</style></head><body>' . $content . '</body></html>';

        $encoded = $this->cache->get('nova_rechtstexte_pdf_' . hash('sha256', $html), static function (ItemInterface $item) use ($html): string {
            $item->expiresAfter(604800);

            // Keine Dateien oder Adressen nachladen, kein PHP
            $dompdf = new Dompdf(new Options(['isRemoteEnabled' => false, 'isPhpEnabled' => false, 'defaultFont' => 'Helvetica']));
            $dompdf->setPaper('A4');
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->render();

            return base64_encode((string) $dompdf->output());
        });

        $pdf = (string) base64_decode($encoded, true);
        if (!str_starts_with($pdf, '%PDF-')) {
            throw new \RuntimeException('PDF-Erzeugung fehlgeschlagen');
        }

        return $pdf;
    }
}
