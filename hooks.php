<?php

declare(strict_types=1);

/**
 * ksf_FA_Sales — CREATE_SALES_INVOICE responder.
 *
 * Owns exactly one capability: raising a native FA sales invoice from staged
 * order lines, so Import Staging can orchestrate invoicing without owning FA's
 * transactional mechanics. The write is delegated to FA's own Cart
 * (`Cart::write()` -> `write_sales_invoice`), so GL, tax, allocation and
 * numbering are FA's, not ours.
 *
 * Source systems (Square, WooCommerce) MUST NOT call this. They stage orders
 * into ISU; ISU, after human review and duplicate-matching, is what requests
 * the invoice. Same rule as CRM's CREATE_CUSTOMER and ksf_FA_Payment's
 * CREATE_PAYMENT.
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_Sales
 * @since 1.0.0
 */

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

define('SS_ksf_FA_Sales', 152 << 8);

class hooks_ksf_FA_Sales extends hooks
{
    var $module_name = 'ksf_FA_Sales';
    var $version = '1.0.0';

    /**
     * @return array [0] => security_areas, [1] => security_sections
     */
    function install_access()
    {
        $security_sections[SS_ksf_FA_Sales] = _("Sales");

        $security_areas['SA_ksf_FA_SALES_INVOICE'] = array(SS_ksf_FA_Sales | 1, _("Import Invoice"));

        return array($security_areas, $security_sections);
    }

    /**
     * Advertise capabilities for other modules.
     *
     * @return array
     */
    protected function _getAdvertisedValues()
    {
        return array(
            'sales.hooks_version' => '1.0',
            'sales.module_version' => '1.0.0',
            'sales.features' => array('create_sales_invoice', 'search_sales_invoice'),
        );
    }

    /**
     * Create a native FA sales invoice.
     *
     * Accepts an InvoiceDTO or a loosely-keyed array, normalises to a DTO, and
     * delegates the write to InvoiceCreationService. The by-reference $data is
     * REPLACED with the response, because a DTO cannot carry response offsets.
     *
     * @param array|\ksfraser\FrontAccounting\Sales\Entity\InvoiceDTO $data Request DTO or array
     * @param array|null $opts
     * @return array Response: success, invoice_no, trans_type, debtor_no, line_count
     */
    function CREATE_SALES_INVOICE(&$data, $opts = null)
    {
        $autoload = __DIR__ . '/vendor/autoload.php';
        if (!file_exists($autoload)) {
            $data = ['success' => false, 'error' => 'ksf_FA_Sales autoloader missing'];
            return $data;
        }
        require_once $autoload;

        if ($data instanceof \ksfraser\FrontAccounting\Sales\Entity\InvoiceDTO) {
            $dto = $data;
        } elseif (is_array($data)) {
            $dto = \ksfraser\FrontAccounting\Sales\Entity\InvoiceDTO::fromArray($data);
        } else {
            $data = [
                'success' => false,
                'error' => 'CREATE_SALES_INVOICE requires an InvoiceDTO or array payload',
            ];
            return $data;
        }

        try {
            $service = new \ksfraser\FrontAccounting\Sales\Service\InvoiceCreationService();
            $response = $service->createInvoice($dto);
        } catch (\Exception $e) {
            $response = ['success' => false, 'error' => $e->getMessage()];
        }

        $data = $response;
        return $response;
    }

    /**
     * Find candidate FA sales invoices for a staged order.
     *
     * One of possibly SEVERAL providers under hook_invoke_all, so: tag every
     * row with _module and _entity plus the native invoice_no, do NOT write into
     * $data (it is passed by reference to every other provider in turn), and
     * return null to decline rather than to mean "no matches".
     *
     * Returns each candidate's LINE ITEMS as well as its header. That is the
     * point: the caller cannot confirm an invoice from its total, because FA and
     * the source system legitimately compute different totals for the same
     * order. It compares the lines instead.
     *
     * @param array\Ksfraser\FrontAccounting\Sales\Entity\InvoiceDTO $data Search criteria
     * @param array|null $opts
     * @return array|null List of candidates, or null to decline
     */
    function SEARCH_SALES_INVOICE(&$data, $opts = null)
    {
        $autoload = __DIR__ . '/vendor/autoload.php';
        if (!file_exists($autoload)) {
            return array();
        }
        require_once $autoload;

        $criteria = $this->searchCriteria($data);
        if ($criteria === array()) {
            // Decline, so another provider gets a turn.
            return null;
        }

        try {
            $service = new \ksfraser\FrontAccounting\Sales\Service\InvoiceSearchService();
            $candidates = $service->findCandidates($criteria);
        } catch (\Exception $e) {
            if (function_exists('hook_invoke_all')) {
                $payload = [
                    'module' => $this->module_name,
                    'level' => 'error',
                    'message' => 'ksf_FA_Sales: SEARCH_SALES_INVOICE failed: ' . $e->getMessage(),
                ];
                hook_invoke_all('ksf_log', $payload);
            }
            return array();
        }

        foreach ($candidates as &$candidate) {
            $candidate['_module'] = $this->module_name;
            $candidate['_entity'] = 'sales_invoice';
        }
        unset($candidate);

        return $candidates;
    }

    /**
     * Extract supported search criteria from the request payload.
     *
     * @param array $data
     * @return array Empty when there is nothing to search for
     */
    private function searchCriteria(array $data)
    {
        $allowed = array(
            'debtor_no', 'date_from', 'date_to', 'reference',
            'amount', 'amount_tolerance_percent', 'limit',
        );

        $criteria = array();
        foreach ($allowed as $key) {
            if (isset($data[$key]) && $data[$key] !== '') {
                $criteria[$key] = $data[$key];
            }
        }

        return $criteria;
    }
}
