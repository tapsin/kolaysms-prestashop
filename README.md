# KolaySMS for PrestaShop 8.x

> **Beta.** Bu sürüm bir PrestaShop mağazasına kurulup orada duman testinden geçirilemedi. Birim testleri ve `php -l` geçti; canlı kurulum doğrulanmadı.

> **Beta.** This release was not install-tested in a PrestaShop shop. Unit tests and `php -l` passed; a full shop install was not completed.

[KolaySMS](https://kolaysms.com.tr) üzerinden sipariş durumu ve isteğe bağlı yönetici yeni sipariş SMS’i gönderen bir PrestaShop 8 modülü.

A PrestaShop 8 module that sends customer order-status SMS and an optional admin new-order SMS through [KolaySMS](https://kolaysms.com.tr).

**Bir KolaySMS hesabı ve API anahtarı gerekir.** Bu modül PrestaShop SA ile bağlı değildir.

A **KolaySMS account and API token are required**. This module is not affiliated with PrestaShop SA.

Kaynak, PrestaShop **1.7 ile de çalışacak şekilde** yazılmıştır (PHP 7.4 sözdizimi; `actionOrderStatusPostUpdate` ve `actionValidateOrder` kancaları 1.7’de vardır). 1.7 çalışma zamanında denenmedi.

---

## Türkçe

### Nedir?

Sipariş doğrulanınca ve sipariş durumu değişince SMS gönderir. Müşteri kaydında OTP **1.0.0’da yoktur** (v2 için planlanmıştır).

### Özellikler

- **Modüller → Modül Yöneticisi → KolaySMS → Yapılandır**
- API anahtarı (kaydedildikten sonra yeniden gösterilmez)
- Durum başına düzenlenebilir müşteri şablonları ve yönetici yeni sipariş şablonu
- Test SMS’i ve gönderim günlüğü
- **ASCII kipi varsayılan olarak açık.** KolaySMS UTF-8 kabul eder; teslimat operatöre bağlı olabilir
- Birlikte verilen `kolaysms-php` istemcisi
- İngilizce ve Türkçe dil dosyaları

Kancalar:

- `actionValidateOrder` — yönetici yeni sipariş SMS’i ve ilk müşteri durum SMS’i
- `actionOrderStatusPostUpdate` — sonraki durum değişiklikleri (aynı istekte aynı sipariş+durum ikinci kez gönderilmez)

### Gereksinimler

- PrestaShop 8.x (kaynak 1.7 ile uyumlu yazıldı, 1.7 denenmedi)
- PHP 7.4+ (1.7 hedefi)
- https://kolaysms.com.tr hesabı, API anahtarı ve kredi

### Kurulum

GitHub Sürümler sayfasındaki `kolaysms.zip` dosyasını Modül Yöneticisi’nden yükleyin. Arşivin üst düzeyinde `kolaysms/` klasörü olmalıdır.

### Yapılandırma ve yer tutucular

`{order_id}`, `{reference}`, `{firstname}`, `{lastname}`, `{telephone}`, `{email}`, `{status}`, `{total}`, `{currency}`, `{store_name}`, `{payment}`, `{date}`

API `https://kolaysms.com.tr/api/send` adresine gider. Başarı: HTTP 2xx **ve** `ID:<ileti kimliği>`.

### Durum / Status

Sürüm **1.0.0, beta**. Bu ortamda `php -l` (61 PHP dosyası) temizdir; birim testleri 38 test / 71 iddiadır. **Tam bir PrestaShop 8 kurulumu ve Modül Yöneticisi yüklemesi yapılmadı.** PrestaShop 1.7 çalışma zamanında denenmedi. Kayıt OTP’si yoktur. **Gerçek SMS gönderimi test edilmedi.**

### Lisans

AFL-3.0. `LICENSE` dosyasına bakın.

---

## English

### What it is

A PrestaShop module for customer order-status SMS and an optional admin new-order SMS. Registration OTP is **not in 1.0.0** (planned for v2). The source is written to stay compatible with PrestaShop 1.7; that path has not been runtime-tested.

### Features

- Configure at Modules → Module Manager → KolaySMS → Configure
- API token is not re-displayed after save
- Editable per-status customer templates and an admin new-order template
- Test SMS and a sent-message log
- **ASCII mode on by default.** KolaySMS accepts UTF-8, but delivery can depend on the operator
- Bundled `kolaysms-php` client
- English and Turkish translations
- Hooks: `actionValidateOrder` (admin new-order + initial customer status SMS), `actionOrderStatusPostUpdate` (later status changes; the same order+status is not sent twice in one request)

### Requirements

- PrestaShop 8.x (source aims at 1.7 as well; 1.7 was not runtime-tested)
- PHP 7.4+
- A KolaySMS account, API token and credits at https://kolaysms.com.tr

### Installation

Upload `kolaysms.zip` from GitHub Releases in Module Manager. The archive must contain a top-level `kolaysms/` folder.

### Placeholders

`{order_id}`, `{reference}`, `{firstname}`, `{lastname}`, `{telephone}`, `{email}`, `{status}`, `{total}`, `{currency}`, `{store_name}`, `{payment}`, `{date}`

Success is HTTP 2xx **and** `ID:<message id>`.

### Durum / Status

Version **1.0.0, beta**. In this workspace, `php -l` (61 PHP files) was clean and unit tests were 38 tests / 71 assertions. **A full PrestaShop 8 install and Module Manager upload were not completed.** PrestaShop 1.7 was not run. Registration OTP is absent. **Real SMS sending was not tested.**

### License

AFL-3.0. See `LICENSE`.

---

## 💝 Destekle / Support

Eğer bu proje sana yararlı olduysa, lütfen destekle:

- **Bağış**: [nowpayments.io/donation/tapsin](https://nowpayments.io/donation/tapsin)
- **GitHub Sponsor**: [Sponsor olmak için tıkla](https://github.com/sponsors/tapsin)
- **Ko-fi**: [Ko-fi.com/tapsin](https://ko-fi.com/tapsin)
- ⭐ **GitHub'da yıldız ver** — Gratis ve yardımcı! 
