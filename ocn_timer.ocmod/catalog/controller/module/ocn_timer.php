<?php
namespace Opencart\Catalog\Controller\Extension\OcnTimer\Module;

class OcnTimer extends \Opencart\System\Engine\Controller {
	public function index(): string {
		if (!$this->config->get('module_ocn_timer_status')) return '';
		$this->load->language('extension/ocn_timer/module/ocn_timer');
		$data['entries'] = [];
		foreach ((array)$this->config->get('module_ocn_timer_entries') as $row) {
			if (!empty($row['link']) && !str_starts_with($row['link'], 'https://')) continue;
			$row['seconds'] = strtotime($row['value'] . ' UTC') - time();
			if ($row['seconds'] <= 0) continue;
			$data['entries'][] = $row;
		}
		if (!$data['entries']) return '';
		return $this->load->view('extension/ocn_timer/module/ocn_timer', $data);
	}
}
