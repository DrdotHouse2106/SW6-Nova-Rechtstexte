# 1.17.0
- Privacy policy: new block "KI-Dienstleister (Verwaltung mit Claude)" (`kidienstleister`) for shops that manage orders and enquiries with the AI service Claude. Off by default, can be enabled per sales channel, not detected automatically
- Privacy policy: the AI search correction now names Anthropic Ireland, Limited (contracting party for customers in the EEA) instead of Anthropic PBC
- New: **withdrawal policy and terms as PDF attached to the order confirmation** (per sales channel, off by default, optionally also the policy for services). If generation fails the mail is still sent; the mail template variable `novaRechtstexteAnhang` tells whether the PDFs are attached
- Privacy policy: new paragraph on accounting software, shown only if the field is filled

# 1.16.1
- Footer "Withdraw from contract" button with fixed colours (white, black text/border) instead of the theme primary colour

# 1.16.0
- New: highlighted "Withdraw from contract" button on every page above the bottom footer and in the customer account below "Orders", linking to [[Widerrufsfunktion]] (setting, default on)
- Template "Rücksendung": no longer refuses unpaid returns (asks for sufficient postage instead), refund mentions outbound shipping costs, free return label for complaints

# 1.15.1
- [[Lieferländer]]: the allowed countries of Nova Shipping Costs only restrict the list if the sales channel has no other shipping methods

# 1.15.0
- Cancellation policy: the [[Rücksendekosten Spedition]] estimate now explicitly applies only to goods that cannot be returned by post (freight), not to parcel goods
- [[Lieferländer]]: with more than 40 countries, "alle Länder außer …" (active countries not delivered to) instead of a long list

# 1.14.0
- New: block **`osspreise`**, detected automatically when Nova OSS Prices is active in the sales channel; “Zahlung und Versand” then explains that consumers in other EU countries pay the VAT of their country and the final price is shown in the cart once the country is known

# 1.13.0
- **Withdrawal notice in the statutory wording:** start of period per design note 1 c ("the last goods"), freight block without "parcel-capable", without pickup promise and without fixed flat fee; instead the statutory estimate "Die Kosten werden auf höchstens etwa … EUR geschätzt." (design note 5 b)
- New placeholder `[[Rücksendekosten Spedition]]` (estimated maximum return cost in EUR); empty = sentence omitted
- Withdrawal notice for services: "beginnen soll" as in the statutory model

# 1.12.1
- Template "Rücksendung" (returns): the 14-day return period and refund period are now stated on the page. Google Merchant Center rejected return policies because the period was only in the withdrawal notice

# 1.12.0
- **Shipping costs with Nova Versandkosten:** the automatic overview showed "free shipping" for its shipping methods (0 € matrix in Shopware, price is calculated in the cart). If Nova Versandkosten is active, prices now come from its calculator: weight steps in the home country incl. current surcharges, letter parcel/small parcel with goods value limit, transit time, notes on bulky goods, multiple parcels and abroad, texts for freight, "on request" and pickup. Without the plugin nothing changes
- New placeholder `[[Lieferländer]]` (countries of the sales channel, limited to Nova Versandkosten's allowed countries); "Zahlung und Versand" now lists them
- "Zahlung und Versand": a product-specific shipping date or order deadline shown on the product page or in the cart takes precedence

# 1.11.1
- EU legal guarantee notice: the modal is now rendered at the end of the page instead of inside the buy box. On desktop the backdrop covered it (sticky buy box), close and Esc did not work

# 1.11.0
- **EU legal guarantee notice** (Implementing Regulation (EU) 2025/1960, mandatory since 27.09.2026): link "Your legal guarantee rights" below the buy box and at checkout, opening the official EU graphic (German, colour, unchanged) with a link to europa.eu/youreurope/garantien; full text as alt text. New setting (default on, can be switched off per sales channel). Order confirmation hint in the README

# 1.10.0
- **Withdrawal notice (goods and services):** sentence on the electronic withdrawal function now in the official wording of design note 3 (Annex 1 EGBGB, since 19.06.2026), with the address of the function and confirmation on a durable medium incl. content, date and time. New placeholder `[[Widerrufsfunktion]]`; empty = reference to the "Vertrag widerrufen" link
- **Packaging notice:** new legal basis § 39 VerpackDG (VerpackG repealed since 12.08.2026), take-back only for packaging not subject to system participation, "reusable packaging", primary production packaging, purpose of the return

# 1.9.0
- **Consumer dispute resolution (§ 36 VSBG):** imprint and terms said "willing but not obliged" without naming a body. New setting "[[Schlichtungsstelle]]": filled → willingness with name, address and website of the body; empty → "not willing and not obliged"
- "Payment and shipping" and privacy policy (block `paypal`): no fixed list of PayPal payment methods any more (SEPA direct debit, Multibanco etc. can be switched off per shop), but "as shown during checkout" with examples

# 1.8.9
- Terms template: block `gocardless` now also in the “Payment” section – SEPA direct debit via GoCardless SAS, mandate on the GoCardless page, pre-notification by GoCardless by email (no fixed period in the text), “Pay by Bank” as instant transfer, sufficient funds/returned debit. The general `lastschrift` block (own direct debit with 5-day pre-notification) stays separate

# 1.8.8
- Privacy template: new block `gocardless` in the “payment service providers” section for Nova GoCardless – SEPA Direct Debit via GoCardless SAS (Paris): data transmitted (name, e-mail, billing address, order number, amount), bank details and mandate only on GoCardless' page, feedback only on the mandate and collection status, GoCardless' own processing (account checks, fraud prevention, advance notice), link to the payer privacy notice. Detected automatically when Nova GoCardless is installed and active and the payment method is active and assigned to the sales channel; also in the lists “used blocks” and “never use”
- Page “payment and shipping”: entry “SEPA Direct Debit via GoCardless” in the payment method list (block `gocardless`)

# 1.8.7
- Privacy template: new block `bestandskundenwerbung` in the “advertising” section for Nova Nachfrage – one e-mail after shipping asking for a review and pointing out similar products of our own, legal basis § 7(3) UWG in conjunction with Art. 6(1)(f) GDPR, right to object (unsubscribe link in every e-mail, only transmission costs at basic rates), objection stored permanently as a hash only, sending log deleted after 400 days, note on Google for the Google review. Detected automatically when Nova Nachfrage is installed, active and switched on for the sales channel; also in the lists “used blocks” and “never use”

# 1.8.6
- Automatic detection: the blocks `tagmanager`, `erweitertekonversionen`, `suchauswertung` and `kisuche` now only apply when Nova Tag Manager or Nova Search is actually **active**. Previously the settings that Shopware keeps after a plugin is deactivated were enough – the privacy policy could then describe processing that does not take place. Nova Termine and Nova Versandkosten are now checked the same way (plugin active in the plugin manager, not only loadable)
- Privacy template, block `erweitertekonversionen`: e-mail, phone and name are hashed **on our server** before transmission (since Nova Tag Manager 1.2.0), not in the browser; street, city, postcode and country explicitly named as unhashed. If you keep your own copy of the text in a Shopping Experience, adjust the sentence there as well
- Conditional sections: a PCRE error while searching for `[[wenn …]]`/`[[bis …]]` is now always detected and logged (previously it could go unnoticed when the second search succeeded – the markers then stayed visible in the text)

# 1.8.5
- Privacy template: new block `tourbenachrichtigung` for the tour notification of Nova Versandkosten (1.2.0+) – purpose, data (e-mail, postcode, customer account and address if applicable, timestamps), double opt-in, unsubscribe via the link in every e-mail or in the account, deletion of unconfirmed sign-ups after 7 days and inactive ones after 24 months, legal basis consent (Art. 6(1)(a) GDPR). Detected automatically when Nova Versandkosten is active and the tour notification is switched on for the sales channel; also in the lists “used blocks” and “never use”

# 1.8.4
- Terms template: new block `versandanfrage` in “conclusion of contract” – with “shipping costs on request” the order is first a non-binding request; the contract is only concluded when the communicated total is paid; without payment within the stated period it is cancelled. Detected automatically when Nova Versandkosten (1.1.0+) is active and the shipping method “on request” is active and assigned to the sales channel; also in the lists “used blocks” and “never use”

# 1.8.3
- Removed the block for an external search service from the privacy template (no longer used; search runs locally via Nova Search). A leftover selection in the configuration is ignored

# 1.8.2
- Privacy template: new block `treffenmelden` for the event suggestion form (Nova Termine), detected automatically when Nova Termine is active

# 1.8.1
- Privacy template, block `suchauswertung` (Nova Search): paragraph on the voluntary **search result feedback** added – rating and short text, stored without IP address or account reference, deleted after 12 months

# 1.8.0
- Privacy template extended: product uploads (Nova Upload) with retention, enhanced conversions (hashed customer data, block `erweitertekonversionen`), site search analytics (`suchauswertung`) and AI search correction via Anthropic (`kisuche`) – all auto-detected

# 1.7.2
- More robust: if a replacement fails with a PCRE error (invalid UTF-8, very long texts), the text of that step is kept instead of being emptied; the error is logged
- Condition loop stops as soon as nothing changes

# 1.7.1
- Own plugin icon (previously showed the Nova Upload icon by mistake)

# 1.7.0
- New: time-based sections `[[bis DATE]] … [[ende]]` and `[[ab DATE]] … [[ende]]` for any Shopping Experience text

# 1.6.2
- "-" means empty for this sales channel; imprint VAT line optional

# 1.6.1
- Returns and core part templates made generic; shop-specific values in configuration

# 1.6.0
- New templates: returns and core part returns; new placeholders

# 1.5.1
- Building block aliases for starter batteries

# 1.5.0
- New templates: battery notes (EU Battery Regulation/BattDG), packaging notes (VerpackG)

# 1.4.1
- Imprint template: shop line shows the domain only

# 1.4.0
- New: German legal text templates with building blocks, automatic numbering, more placeholders

# 1.3.1
- Shipping table: shorter ranges

# 1.3.0
- Automatic shipping table: customer label from rule description, "-" hides a rule; grouped by rule

# 1.2.1
- README: disclaimer – no legal advice, no liability for text templates

# 1.2.0
- New: automatic shipping cost table from the sales channel's shipping methods

# 1.1.0
- New: building blocks – conditional sections per sales channel with auto-detection

# 1.0.0
- First version: per-sales-channel placeholders in shopping experience texts
