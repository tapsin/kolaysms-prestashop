# Changelog

## 1.0.0 - 2026-12-05

- Initial PrestaShop 8.x module (source aims to stay 1.7-compatible: PHP 7.4 syntax and the same hooks).
- Hooks: `actionOrderStatusPostUpdate`, `actionValidateOrder`.
- Admin configuration: token, ASCII mode (on by default), test SMS, per-status templates, admin new-order SMS, log.
- Success is parsed from a KolaySMS body containing `ID:<message id>`.
- Registration OTP is not included (planned for v2).
