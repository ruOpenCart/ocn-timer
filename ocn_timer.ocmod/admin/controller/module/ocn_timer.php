<?php
namespace Opencart\Admin\Controller\Extension\OcnTimer\Module;

class OcnTimer extends \Opencart\System\Engine\Controller {
	private const ROUTE = 'extension/ocn_timer/module/ocn_timer';
	private const KIT = 'extension/ocn_timer/kit/';
	private const GROUP = 'module_ocn_timer';
	private const HISTORY = ['type' => 'setting', 'group' => self::GROUP];
	public function install(): void {
		if (!$this->user->hasPermission('modify', 'extension/module')) return;

		$this->load->model(self::KIT . 'setup');
		$this->model_extension_ocn_timer_kit_setup->install();
	}

	public function uninstall(): void {
		if (!$this->user->hasPermission('modify', 'extension/module')) return;
		$this->load->model(self::KIT . 'setup');
		$this->model_extension_ocn_timer_kit_setup->uninstall();
	}

	public function index(): void {
		$this->load->language(self::ROUTE);
		$this->load->language(self::KIT . 'settings_history');
		$this->document->setTitle($this->language->get('heading_title'));
		$token = 'user_token=' . $this->session->data['user_token'];
		$data['back'] = $this->url->link('marketplace/extension', $token . '&type=module');
		$data['save'] = $this->url->link(self::ROUTE . '.save', $token);
		$data['can_modify'] = $this->user->hasPermission('modify', self::ROUTE);
		if ($data['can_modify']) {
			$this->load->model(self::KIT . 'setup');
			$this->model_extension_ocn_timer_kit_setup->ensure();
		}

		$data['status'] = $this->config->get(self::GROUP . '_status');
		$data['entries'] = $this->config->get(self::GROUP . '_entries') ?: [];
		$this->load->model(self::KIT . 'version');
		$data['version_panel'] = $this->model_extension_ocn_timer_kit_version->panel(self::ROUTE);
		$data['history_url'] = $this->url->link(self::ROUTE . '.settingsHistory', $token);
		$this->document->addStyle('../extension/ocn_timer/admin/view/stylesheet/kit/settings-history.css');
		$data['ocn_notice'] = (require DIR_EXTENSION . 'ocn_timer/system/library/kit/notice.php')((string)$this->config->get('config_language_admin'));
		foreach (['header', 'column_left', 'footer'] as $part) $data[$part] = $this->load->controller('common/' . $part);
		$this->response->setOutput($this->load->view(self::ROUTE, $data));
	}

	public function release(): void {
		$this->load->model(self::KIT . 'version');
		$this->model_extension_ocn_timer_kit_version->endpoint(self::ROUTE);
	}

	public function settingsHistory(): void {
		$this->load->language(self::ROUTE);
		$this->load->model(self::KIT . 'settings_history');
		$this->model_extension_ocn_timer_kit_settings_history->handle('timer', self::HISTORY + [
			'validate' => function (array $data): array {
				return !$data || $this->settings($data) == $data ? [] : [$this->language->get('error_rule')];
			}
		]);
	}

	public function save(): void {
		$this->load->language(self::ROUTE);
		$this->response->addHeader('Content-Type: application/json');
		if ($this->request->server['REQUEST_METHOD'] !== 'POST' || !$this->user->hasPermission('modify', self::ROUTE)) {
			$json['error'] = $this->language->get('error_permission');
		} elseif (!$settings = $this->settings($this->request->post)) {
			$json['error'] = $this->language->get('error_rule');
		} else {
			$this->load->model('setting/setting');
			$this->load->model(self::KIT . 'settings_history');
			$history = $this->model_extension_ocn_timer_kit_settings_history;
			$before = $history->read('timer', 0, self::HISTORY);
			$this->model_setting_setting->editSetting(self::GROUP, $settings);
			$history->record('timer', 0, $before, self::HISTORY);
			$json['success'] = $this->language->get('text_success');
		}
		$this->response->setOutput(json_encode($json));
	}

	private function settings(array $input): array {
		$prefix = self::GROUP . '_';
		$status = $input[$prefix . 'status'] ?? '0';
		if (!in_array($status, [0, 1, '0', '1'], true)) return [];
		$entries = [];
		$rows = $input[$prefix . 'entries'] ?? [];
		if (!is_array($rows) || count($rows) > 1) return [];
		foreach ($rows as $row) {
			if (!is_array($row)) return [];
			foreach (['title','value','link'] as $key) {
				if (!is_string($row[$key] ?? null)) return [];
				$row[$key] = trim(html_entity_decode($row[$key], ENT_QUOTES, 'UTF-8'));
			}
			if (!$row['title'] && !$row['value'] && !$row['link']) continue;
			if ($row['title'] === '' || strlen($row['title']) > 300) return [];
			if ($row['link'] !== '' && (!str_starts_with($row['link'], 'https://') || !filter_var($row['link'], FILTER_VALIDATE_URL))) return [];
			$date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $row['value'], new \DateTimeZone('UTC'));
			if (!$date || $date->format('Y-m-d\TH:i') !== $row['value']) return [];
			$entries[] = ['title'=>$row['title'], 'value'=>$row['value'], 'link'=>$row['link']];
		}
		if ($status && !$entries) return [];
		return [$prefix . 'status'=>(int)$status, $prefix . 'entries'=>$entries];
	}
}
