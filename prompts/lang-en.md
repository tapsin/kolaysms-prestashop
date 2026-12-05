Write a PrestaShop 8 module translation file in the classic $_MODULE format, English.

Output ONLY the PHP file:
<?php
global $_MODULE;
$_MODULE = array();
then one line per string:
$_MODULE['<{kolaysms}prestashop>kolaysms_MD5'] = 'English text';

The MD5 must be the md5() hex digest of the SOURCE English string (the first argument of $this->l('...') / $this->trans), lowercase hex, no extra spaces. I will also recompute hashes; still hash correctly.

Include exactly these source strings (use them as the English values too):

KolaySMS
Send order and admin SMS via KolaySMS.
Are you sure you want to uninstall KolaySMS?
Settings saved successfully.
Test SMS sent successfully.
Test SMS failed. Check the API token, the phone number and the log.
Invalid Turkish mobile number.
API token
Saved (leave blank to keep)
Get your token from kolaysms.com.tr. A KolaySMS account is required. Leave blank to keep the saved token.
Transliterate Turkish characters to ASCII (recommended default)
KolaySMS accepts UTF-8, but some mobile operators may not deliver messages that contain Turkish characters. Leave this enabled unless you have confirmed delivery of accented text. Uncheck it to send UTF-8 unchanged.
Admin phone (new-order SMS)
Send a new-order SMS to the admin phone
Admin new-order template
Customer SMS templates by order status (leave a status blank to skip it)
Placeholders: {order_id}, {firstname}, {lastname}, {telephone}, {email}, {status}, {total}, {currency}, {store_name}, {payment}, {reference}, {date}
Keep a sent-message log
Test phone number
Send test SMS
Clear log
Enable KolaySMS
Sent-message log
Date
Phone
Status
Context
Message
Message ID
Error
No log entries found.
Phone OTP at customer registration is planned for a future version.
You do not have permission to do this.

No closing ?>.
