<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__DIR__) . '/lib/kolaysms/autoload.php';

/**
 * Send SMS and write the local log. The API token is never returned.
 */
class KolaySmsGateway
{
    /**
     * @return \KolaySms\MessageResult
     */
    public static function send($phone, $message, $context)
    {
        $token = (string) Configuration::get('KOLAYSMS_TOKEN');
        $ascii = Configuration::get('KOLAYSMS_ASCII_MODE');
        $asciiMode = (false === $ascii || null === $ascii) ? true : ('0' !== (string) $ascii && '' !== (string) $ascii);

        $transport = null;
        if (isset($GLOBALS['kolaysms_test_transport']) && $GLOBALS['kolaysms_test_transport'] instanceof KolaySms\Http\TransportInterface) {
            $transport = $GLOBALS['kolaysms_test_transport'];
        }

        try {
            $client = new KolaySms\Client($token, ['ascii_mode' => $asciiMode], $transport);
            $result = $client->send((string) $phone, (string) $message);
        } catch (KolaySms\Exception\KolaySmsException $exception) {
            $result = KolaySms\MessageResult::failure('exception', 0, $exception->getMessage());
        }

        if (self::isToggle('KOLAYSMS_LOG_ENABLED', true)) {
            self::addLog(
                KolaySms\Phone::normalize((string) $phone) ?: (string) $phone,
                $result->isSuccess() ? 'sent' : 'failed',
                (string) $context,
                KolaySms\Module\Templates::hideOtp((string) $context, (string) $message),
                $result->getMessageId(),
                $result->isSuccess() ? '' : ($result->getBody() ?: $result->getErrorCode())
            );
        }

        return $result;
    }

    /**
     * @param Order $order
     * @param OrderState|null $status
     *
     * @return array<string, string>
     */
    public static function vars($order, $status = null)
    {
        $customer = new Customer((int) $order->id_customer);
        $addressId = (int) $order->id_address_delivery;
        $address = new Address($addressId);
        $currency = new Currency((int) $order->id_currency);
        $statusName = '';
        if ($status && isset($status->name)) {
            $names = $status->name;
            if (is_array($names)) {
                $lang = (int) $order->id_lang;
                $statusName = isset($names[$lang]) ? (string) $names[$lang] : (string) reset($names);
            } else {
                $statusName = (string) $names;
            }
        }

        return [
            'order_id' => (string) $order->id,
            'reference' => (string) $order->reference,
            'firstname' => (string) $customer->firstname,
            'lastname' => (string) $customer->lastname,
            'telephone' => ('' !== (string) $address->phone_mobile) ? (string) $address->phone_mobile : (string) $address->phone,
            'email' => (string) $customer->email,
            'status' => $statusName,
            'total' => (string) $order->total_paid,
            'currency' => (string) $currency->iso_code,
            'store_name' => (string) Configuration::get('PS_SHOP_NAME'),
            'payment' => (string) $order->payment,
            'date' => (string) $order->date_add,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function statusTemplates()
    {
        $raw = Configuration::get('KOLAYSMS_STATUS_TEMPLATES');
        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        $out = [];
        foreach ($decoded as $id => $template) {
            $out[(int) $id] = (string) $template;
        }

        return $out;
    }

    public static function addLog($phone, $status, $context, $message, $messageId, $error)
    {
        $table = _DB_PREFIX_ . 'kolaysms_log';
        Db::getInstance()->insert('kolaysms_log', [
            'phone' => pSQL($phone),
            'status' => pSQL($status),
            'context' => pSQL($context),
            'message' => pSQL($message, true),
            'message_id' => pSQL($messageId),
            'error' => pSQL($error, true),
            'date_add' => date('Y-m-d H:i:s'),
        ]);
        unset($table);
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function getLogs($limit = 50)
    {
        $limit = (int) $limit;
        if ($limit < 1) {
            $limit = 50;
        }
        $sql = 'SELECT * FROM `' . _DB_PREFIX_ . 'kolaysms_log` ORDER BY `id_kolaysms_log` DESC LIMIT ' . (int) $limit;
        $rows = Db::getInstance()->executeS($sql);

        return is_array($rows) ? $rows : [];
    }

    public static function clearLogs()
    {
        Db::getInstance()->execute('TRUNCATE TABLE `' . _DB_PREFIX_ . 'kolaysms_log`');
    }

    public static function isToggle($key, $default = true)
    {
        $value = Configuration::get($key);
        if (false === $value || null === $value) {
            return (bool) $default;
        }

        return '0' !== (string) $value && '' !== (string) $value;
    }
}
