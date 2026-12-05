<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/classes/KolaySmsGateway.php';

class KolaySms extends Module
{
    /** @var array<string, bool> */
    private $sentStatus = [];

    /** @var array<string, string> */
    private $fields_value = [];

    public function __construct()
    {
        $this->name = 'kolaysms';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'Sercan TAPSIN';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = [
            'min' => '1.7.0.0',
            'max' => _PS_VERSION_,
        ];

        parent::__construct();

        $this->displayName = $this->l('KolaySMS');
        $this->description = $this->l('Send order and admin SMS via KolaySMS.');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall KolaySMS?');
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('actionOrderStatusPostUpdate')
            && $this->registerHook('actionValidateOrder')
            && $this->installDb()
            && Configuration::updateValue('KOLAYSMS_TOKEN', '')
            && Configuration::updateValue('KOLAYSMS_ASCII_MODE', '1')
            && Configuration::updateValue('KOLAYSMS_ENABLED', '1')
            && Configuration::updateValue('KOLAYSMS_ADMIN_PHONE', '')
            && Configuration::updateValue('KOLAYSMS_ADMIN_NEW_ORDER', '1')
            && Configuration::updateValue('KOLAYSMS_ADMIN_TEMPLATE', 'New order #{order_id} ({reference}) from {firstname} {lastname}. Total: {total} {currency}.')
            && Configuration::updateValue('KOLAYSMS_LOG_ENABLED', '1')
            && Configuration::updateValue('KOLAYSMS_STATUS_TEMPLATES', '{}');
    }

    public function uninstall()
    {
        $keys = [
            'KOLAYSMS_TOKEN',
            'KOLAYSMS_ASCII_MODE',
            'KOLAYSMS_ENABLED',
            'KOLAYSMS_ADMIN_PHONE',
            'KOLAYSMS_ADMIN_NEW_ORDER',
            'KOLAYSMS_ADMIN_TEMPLATE',
            'KOLAYSMS_LOG_ENABLED',
            'KOLAYSMS_STATUS_TEMPLATES',
        ];
        foreach ($keys as $key) {
            Configuration::deleteByName($key);
        }
        Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'kolaysms_log`');

        return parent::uninstall();
    }

    private function installDb()
    {
        $sql = file_get_contents(__DIR__ . '/sql/install.sql');
        if (!is_string($sql) || '' === $sql) {
            return false;
        }
        $sql = str_replace(['PREFIX_', 'ENGINE_TYPE'], [_DB_PREFIX_, _MYSQL_ENGINE_], $sql);

        return (bool) Db::getInstance()->execute($sql);
    }

    public function hookActionValidateOrder($params)
    {
        if (!KolaySmsGateway::isToggle('KOLAYSMS_ENABLED', true)) {
            return;
        }
        if (empty($params['order']) || !($params['order'] instanceof Order)) {
            return;
        }
        /** @var Order $order */
        $order = $params['order'];
        $status = isset($params['orderStatus']) ? $params['orderStatus'] : null;

        if (KolaySmsGateway::isToggle('KOLAYSMS_ADMIN_NEW_ORDER', true)) {
            $adminPhone = (string) Configuration::get('KOLAYSMS_ADMIN_PHONE');
            $template = trim((string) Configuration::get('KOLAYSMS_ADMIN_TEMPLATE'));
            if ('' !== $adminPhone && '' !== $template) {
                $message = KolaySms\Module\Templates::render($template, KolaySmsGateway::vars($order, $status));
                KolaySmsGateway::send($adminPhone, $message, 'admin_new_order');
            }
        }

        if ($status) {
            $this->sendStatusSms($order, $status);
        }
    }

    public function hookActionOrderStatusPostUpdate($params)
    {
        if (!KolaySmsGateway::isToggle('KOLAYSMS_ENABLED', true)) {
            return;
        }
        if (empty($params['id_order']) || empty($params['newOrderStatus'])) {
            return;
        }
        $order = new Order((int) $params['id_order']);
        if (!Validate::isLoadedObject($order)) {
            return;
        }
        $this->sendStatusSms($order, $params['newOrderStatus']);
    }

    /**
     * @param Order $order
     * @param OrderState $status
     */
    private function sendStatusSms($order, $status)
    {
        $statusId = (int) $status->id;
        $key = (int) $order->id . ':' . $statusId;
        if (isset($this->sentStatus[$key])) {
            return;
        }
        $this->sentStatus[$key] = true;

        $templates = KolaySmsGateway::statusTemplates();
        $template = isset($templates[$statusId]) ? trim($templates[$statusId]) : '';
        if ('' === $template) {
            return;
        }
        $vars = KolaySmsGateway::vars($order, $status);
        $phone = $vars['telephone'];
        if ('' === $phone) {
            return;
        }
        KolaySmsGateway::send($phone, KolaySms\Module\Templates::render($template, $vars), 'order_status');
    }

    public function getContent()
    {
        if (!$this->context->employee || !$this->context->employee->id) {
            return '';
        }

        $output = '';

        if (Tools::isSubmit('submitKolaySmsClearLog')) {
            KolaySmsGateway::clearLogs();
            $output .= $this->displayConfirmation($this->l('Settings saved successfully.'));
        }

        if (Tools::isSubmit('submitKolaySmsTest')) {
            $phone = (string) Tools::getValue('KOLAYSMS_TEST_PHONE');
            $result = KolaySmsGateway::send($phone, 'KolaySMS test message from ' . Configuration::get('PS_SHOP_NAME'), 'test_sms');
            if ($result->isSuccess()) {
                $output .= $this->displayConfirmation($this->l('Test SMS sent successfully.'));
            } else {
                $output .= $this->displayError($this->l('Test SMS failed. Check the API token, the phone number and the log.'));
            }
        }

        if (Tools::isSubmit('submitKolaySmsModule')) {
            $token = trim((string) Tools::getValue('KOLAYSMS_TOKEN'));
            if ('' === $token) {
                $token = (string) Configuration::get('KOLAYSMS_TOKEN');
            }
            Configuration::updateValue('KOLAYSMS_TOKEN', $token);
            Configuration::updateValue('KOLAYSMS_ASCII_MODE', Tools::getValue('KOLAYSMS_ASCII_MODE') ? '1' : '0');
            Configuration::updateValue('KOLAYSMS_ENABLED', Tools::getValue('KOLAYSMS_ENABLED') ? '1' : '0');
            Configuration::updateValue('KOLAYSMS_ADMIN_PHONE', (string) Tools::getValue('KOLAYSMS_ADMIN_PHONE'));
            Configuration::updateValue('KOLAYSMS_ADMIN_NEW_ORDER', Tools::getValue('KOLAYSMS_ADMIN_NEW_ORDER') ? '1' : '0');
            Configuration::updateValue('KOLAYSMS_ADMIN_TEMPLATE', (string) Tools::getValue('KOLAYSMS_ADMIN_TEMPLATE'));
            Configuration::updateValue('KOLAYSMS_LOG_ENABLED', Tools::getValue('KOLAYSMS_LOG_ENABLED') ? '1' : '0');

            $incoming = Tools::getValue('KOLAYSMS_STATUS_TEMPLATE');
            $clean = [];
            if (is_array($incoming)) {
                foreach ($incoming as $id => $template) {
                    $clean[(int) $id] = (string) $template;
                }
            }
            Configuration::updateValue('KOLAYSMS_STATUS_TEMPLATES', json_encode($clean));
            $output .= $this->displayConfirmation($this->l('Settings saved successfully.'));
        }

        $output .= '<div class="alert alert-info">' . $this->l('Phone OTP at customer registration is planned for a future version.') . '</div>';
        $output .= $this->renderForm();
        $output .= $this->renderTestForm();
        $output .= $this->renderLog();

        return $output;
    }

    private function renderForm()
    {
        $statuses = OrderState::getOrderStates((int) $this->context->language->id);
        $templates = KolaySmsGateway::statusTemplates();
        $defaultTpl = 'Hello {firstname}, your order {reference} is now {status}. Total: {total} {currency}. {store_name}';

        $statusInputs = [];
        foreach ($statuses as $status) {
            $id = (int) $status['id_order_state'];
            $statusInputs[] = [
                'type' => 'textarea',
                'label' => $status['name'],
                'name' => 'KOLAYSMS_STATUS_TEMPLATE[' . $id . ']',
                'cols' => 40,
                'rows' => 2,
            ];
            $this->fields_value['KOLAYSMS_STATUS_TEMPLATE[' . $id . ']'] = isset($templates[$id]) ? $templates[$id] : $defaultTpl;
        }

        $fields = [
            'form' => [
                'legend' => [
                    'title' => $this->l('KolaySMS'),
                    'icon' => 'icon-cogs',
                ],
                'input' => array_merge(
                    [
                        [
                            'type' => 'switch',
                            'label' => $this->l('Enable KolaySMS'),
                            'name' => 'KOLAYSMS_ENABLED',
                            'is_bool' => true,
                            'values' => [
                                ['id' => 'en_on', 'value' => 1, 'label' => $this->l('Enabled')],
                                ['id' => 'en_off', 'value' => 0, 'label' => $this->l('Disabled')],
                            ],
                        ],
                        [
                            'type' => 'password',
                            'label' => $this->l('API token'),
                            'name' => 'KOLAYSMS_TOKEN',
                            'desc' => $this->l('Get your token from kolaysms.com.tr. A KolaySMS account is required. Leave blank to keep the saved token.'),
                        ],
                        [
                            'type' => 'switch',
                            'label' => $this->l('Transliterate Turkish characters to ASCII (recommended default)'),
                            'name' => 'KOLAYSMS_ASCII_MODE',
                            'is_bool' => true,
                            'desc' => $this->l('KolaySMS accepts UTF-8, but some mobile operators may not deliver messages that contain Turkish characters. Leave this enabled unless you have confirmed delivery of accented text. Uncheck it to send UTF-8 unchanged.'),
                            'values' => [
                                ['id' => 'ascii_on', 'value' => 1, 'label' => $this->l('Enabled')],
                                ['id' => 'ascii_off', 'value' => 0, 'label' => $this->l('Disabled')],
                            ],
                        ],
                        [
                            'type' => 'text',
                            'label' => $this->l('Admin phone (new-order SMS)'),
                            'name' => 'KOLAYSMS_ADMIN_PHONE',
                        ],
                        [
                            'type' => 'switch',
                            'label' => $this->l('Send a new-order SMS to the admin phone'),
                            'name' => 'KOLAYSMS_ADMIN_NEW_ORDER',
                            'is_bool' => true,
                            'values' => [
                                ['id' => 'adm_on', 'value' => 1, 'label' => $this->l('Enabled')],
                                ['id' => 'adm_off', 'value' => 0, 'label' => $this->l('Disabled')],
                            ],
                        ],
                        [
                            'type' => 'textarea',
                            'label' => $this->l('Admin new-order template'),
                            'name' => 'KOLAYSMS_ADMIN_TEMPLATE',
                            'desc' => $this->l('Placeholders: {order_id}, {firstname}, {lastname}, {telephone}, {email}, {status}, {total}, {currency}, {store_name}, {payment}, {reference}, {date}'),
                            'cols' => 40,
                            'rows' => 3,
                        ],
                        [
                            'type' => 'switch',
                            'label' => $this->l('Keep a sent-message log'),
                            'name' => 'KOLAYSMS_LOG_ENABLED',
                            'is_bool' => true,
                            'values' => [
                                ['id' => 'log_on', 'value' => 1, 'label' => $this->l('Enabled')],
                                ['id' => 'log_off', 'value' => 0, 'label' => $this->l('Disabled')],
                            ],
                        ],
                    ],
                    [
                        [
                            'type' => 'html',
                            'name' => 'status_help',
                            'html_content' => '<h4>' . $this->l('Customer SMS templates by order status (leave a status blank to skip it)') . '</h4><p>' . $this->l('Placeholders: {order_id}, {firstname}, {lastname}, {telephone}, {email}, {status}, {total}, {currency}, {store_name}, {payment}, {reference}, {date}') . '</p>',
                        ],
                    ],
                    $statusInputs
                ),
                'submit' => [
                    'title' => $this->l('Save'),
                    'name' => 'submitKolaySmsModule',
                ],
            ],
        ];

        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $helper->module = $this;
        $helper->default_form_language = (int) $this->context->language->id;
        $helper->allow_employee_form_lang = (int) Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG');
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitKolaySmsModule';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false) . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->tpl_vars = [
            'fields_value' => $this->getConfigFormValues(),
        ];
        // merge per-status values assigned above
        if (!empty($this->fields_value) && is_array($this->fields_value)) {
            $helper->tpl_vars['fields_value'] = array_merge($helper->tpl_vars['fields_value'], $this->fields_value);
        }

        return $helper->generateForm([$fields]);
    }

    /**
     * @return array<string, mixed>
     */
    private function getConfigFormValues()
    {
        return [
            'KOLAYSMS_TOKEN' => '',
            'KOLAYSMS_ASCII_MODE' => KolaySmsGateway::isToggle('KOLAYSMS_ASCII_MODE', true) ? 1 : 0,
            'KOLAYSMS_ENABLED' => KolaySmsGateway::isToggle('KOLAYSMS_ENABLED', true) ? 1 : 0,
            'KOLAYSMS_ADMIN_PHONE' => Configuration::get('KOLAYSMS_ADMIN_PHONE'),
            'KOLAYSMS_ADMIN_NEW_ORDER' => KolaySmsGateway::isToggle('KOLAYSMS_ADMIN_NEW_ORDER', true) ? 1 : 0,
            'KOLAYSMS_ADMIN_TEMPLATE' => Configuration::get('KOLAYSMS_ADMIN_TEMPLATE'),
            'KOLAYSMS_LOG_ENABLED' => KolaySmsGateway::isToggle('KOLAYSMS_LOG_ENABLED', true) ? 1 : 0,
        ];
    }

    private function renderTestForm()
    {
        $action = $this->context->link->getAdminLink('AdminModules') . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;

        return '<div class="panel"><h3>' . $this->l('Send test SMS') . '</h3>
            <form method="post" action="' . htmlspecialchars($action, ENT_QUOTES, 'UTF-8') . '">
                <label>' . $this->l('Test phone number') . '</label>
                <input type="text" name="KOLAYSMS_TEST_PHONE" class="form-control" placeholder="0532 123 45 67" />
                <br/>
                <button type="submit" name="submitKolaySmsTest" class="btn btn-default">' . $this->l('Send test SMS') . '</button>
            </form></div>';
    }

    private function renderLog()
    {
        $rows = KolaySmsGateway::getLogs(50);
        $action = $this->context->link->getAdminLink('AdminModules') . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $html = '<div class="panel"><h3>' . $this->l('Sent-message log') . '</h3>';
        $html .= '<form method="post" action="' . htmlspecialchars($action, ENT_QUOTES, 'UTF-8') . '">
            <button type="submit" name="submitKolaySmsClearLog" class="btn btn-default" onclick="return confirm(\'' . $this->l('Are you sure you want to uninstall KolaySMS?') . '\');">' . $this->l('Clear log') . '</button>
        </form>';
        // use a dedicated confirm later if language has a clear string; avoid uninstall confirm for clear.
        $html = '<div class="panel"><h3>' . $this->l('Sent-message log') . '</h3>';
        $html .= '<form method="post" action="' . htmlspecialchars($action, ENT_QUOTES, 'UTF-8') . '">
            <button type="submit" name="submitKolaySmsClearLog" class="btn btn-default">' . $this->l('Clear log') . '</button>
        </form>';
        $html .= '<div class="table-responsive"><table class="table"><thead><tr>';
        foreach (['Date', 'Phone', 'Status', 'Context', 'Message', 'Message ID', 'Error'] as $col) {
            $html .= '<th>' . $this->l($col) . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        if (!$rows) {
            $html .= '<tr><td colspan="7">' . $this->l('No log entries found.') . '</td></tr>';
        } else {
            foreach ($rows as $row) {
                $html .= '<tr>';
                foreach (['date_add', 'phone', 'status', 'context', 'message', 'message_id', 'error'] as $key) {
                    $html .= '<td>' . htmlspecialchars(isset($row[$key]) ? (string) $row[$key] : '', ENT_QUOTES, 'UTF-8') . '</td>';
                }
                $html .= '</tr>';
            }
        }
        $html .= '</tbody></table></div></div>';

        return $html;
    }
}
