Write a PrestaShop 8 module translation file in the classic $_MODULE format, Turkish (to be saved as translations/tr.php).

Output ONLY the PHP file:
<?php
global $_MODULE;
$_MODULE = array();
$_MODULE['<{kolaysms}prestashop>kolaysms_MD5'] = 'Turkish text';

The MD5 must be the md5() hex digest of the SOURCE ENGLISH string (not of the Turkish). Lowercase hex.

Use these English source strings → Turkish values:

KolaySMS → KolaySMS
Send order and admin SMS via KolaySMS. → Sipariş ve yönetici SMS’lerini KolaySMS ile gönderin.
Are you sure you want to uninstall KolaySMS? → KolaySMS kaldırılsın mı?
Settings saved successfully. → Ayarlar başarıyla kaydedildi.
Test SMS sent successfully. → Test SMS’i başarıyla gönderildi.
Test SMS failed. Check the API token, the phone number and the log. → Test SMS’i gönderilemedi. API anahtarını, telefon numarasını ve günlüğü kontrol edin.
Invalid Turkish mobile number. → Geçersiz Türkiye cep numarası.
API token → API anahtarı
Saved (leave blank to keep) → Kayıtlı (korumak için boş bırakın)
Get your token from kolaysms.com.tr. A KolaySMS account is required. Leave blank to keep the saved token. → Anahtarınızı kolaysms.com.tr adresinden alın. KolaySMS hesabı gerekir. Kayıtlı anahtarı korumak için boş bırakın.
Transliterate Turkish characters to ASCII (recommended default) → Türkçe karakterleri ASCII’ye dönüştür (önerilen varsayılan)
KolaySMS accepts UTF-8, but some mobile operators may not deliver messages that contain Turkish characters. Leave this enabled unless you have confirmed delivery of accented text. Uncheck it to send UTF-8 unchanged. → KolaySMS UTF-8 kabul eder; ancak bazı operatörler Türkçe karakter içeren iletileri teslim etmeyebilir. Vurgu işaretli metnin ulaştığını doğrulamadıysanız bu seçeneği açık bırakın. UTF-8 olarak değiştirmeden göndermek için işaretini kaldırın.
Admin phone (new-order SMS) → Yönetici telefonu (yeni sipariş SMS’i)
Send a new-order SMS to the admin phone → Yeni siparişte yönetici telefonuna SMS gönder
Admin new-order template → Yönetici yeni sipariş şablonu
Customer SMS templates by order status (leave a status blank to skip it) → Sipariş durumuna göre müşteri SMS şablonları (atlamak için boş bırakın)
Placeholders: {order_id}, {firstname}, {lastname}, {telephone}, {email}, {status}, {total}, {currency}, {store_name}, {payment}, {reference}, {date} → Yer tutucular: {order_id}, {firstname}, {lastname}, {telephone}, {email}, {status}, {total}, {currency}, {store_name}, {payment}, {reference}, {date}
Keep a sent-message log → Gönderilen iletilerin günlüğünü tut
Test phone number → Test telefon numarası
Send test SMS → Test SMS’i gönder
Clear log → Günlüğü temizle
Enable KolaySMS → KolaySMS’i etkinleştir
Sent-message log → Gönderim günlüğü
Date → Tarih
Phone → Telefon
Status → Durum
Context → Bağlam
Message → İleti
Message ID → İleti kimliği
Error → Hata
No log entries found. → Günlük kaydı bulunamadı.
Phone OTP at customer registration is planned for a future version. → Müşteri kaydında telefonla OTP doğrulaması sonraki bir sürümde planlanmıştır.
You do not have permission to do this. → Bunu yapma izniniz yok.

No closing ?>. Natural Turkish. Correct MD5 of the English sources.
