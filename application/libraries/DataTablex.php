<?php

defined('BASEPATH') or exit('No direct script access allowed');

require 'DataTablesOutput.php';

class DataTablex
{

    public $_CI;
    private $originalData = [];
    private $originalQuery = '';
    private $alias = 'dt';
    private $originalSelect = [];
    private $originalSearch = [];
    private $originalOrder = [];
    private $originalLimit = 0;
    private $originalOffset = 0;
    private $select = [];
    private $search = [];
    private $order = [];
    private $recordsTotal = 0;
    private $recordsFiltered = 0;
    private $limit = 0;
    private $offset = 0;
    private $data = [];

    //--------------------------------------------------------------------

    public function __construct(?array $sql = null)
    {
        $this->_CI = &get_instance();
        if (is_array($sql) and count($sql) > 0) {
            $this->to(is_string($sql[0]) ? $sql[0] : $sql);
        }
    }

    //--------------------------------------------------------------------

    public function to($sql): DataTablex
    {
        if (is_string($sql)) {
            $sql = $this->_CI->db->query($sql);
        }
        return $this
            ->setOriginalData($sql)
            ->setOriginalSelect()
            ->setOriginalSearch()
            ->setOriginalOrder()
            ->setOriginalLength();
    }

    //--------------------------------------------------------------------

    private function setOriginalData(CI_DB_result $sql): DataTablex
    {
        $this->originalData = $sql;
        $this->originalQuery = $this->_CI->db->last_query();
        $this->recordsTotal = $this->originalData->num_rows();
        return $this;
    }

    //--------------------------------------------------------------------

    private function setOriginalSelect(): DataTablex
    {
        $this->originalSelect = $this->originalData->list_fields();
        $this->select = $this->originalSelect;
        return $this;
    }

    //--------------------------------------------------------------------

    private function setOriginalSearch(): DataTablex
    {
        if (empty($value = $_REQUEST['search']['value'] ?? null)) {
            return $this;
        }
        $searchables = array_column($_REQUEST['columns'] ?? [], 'searchable');
        foreach ($searchables as $k => $searchable) {
            if ($searchable === 'true') {
                $this->originalSearch[$this->originalSelect[$k]] = $value;
            }
        }
        $this->search = $this->originalSearch;
        return $this;
    }

    //--------------------------------------------------------------------

    private function setOriginalOrder(): DataTablex
    {
        if (empty($orders = $_REQUEST['order'] ?? null)) {
            return $this;
        }
        foreach ($orders as $order) {
            $this->originalOrder[$this->originalSelect[$order['column']]] = $order['dir'];
        }
        $this->order = $this->originalOrder;
        return $this;
    }

    //--------------------------------------------------------------------

    private function setOriginalLength(): DataTablex
    {
        $this->originalLimit = intval($_REQUEST['length'] ?? null);
        $this->originalOffset = intval($_REQUEST['start'] ?? null);
        $this->limit = $this->originalLimit;
        $this->offset = $this->originalOffset;
        return $this;
    }

    //--------------------------------------------------------------------

    public function setSelect($select, ?int $offset = null): DataTablex
    {
        if (is_string($select)) {
            $select = [$select];
        }
        if (is_null($offset)) {
            $offset = count($this->select);
        }
        array_splice($this->select, $offset, 0, $select);
        return $this;
    }

    //--------------------------------------------------------------------

    public function setSearch($search): DataTablex
    {
        if (is_string($search)) {
            $search = [$search];
        }
        $this->search = $search;
        return $this;
    }

    //--------------------------------------------------------------------

    public function setOrder($order): DataTablex
    {
        if (is_string($order)) {
            $order = [$order];
        }
        $this->order = $order;
        return $this;
    }

    //--------------------------------------------------------------------

    public function setData()
    {
        foreach ($this->select as $select) {
            $this->_CI->db->select($this->alias . '.' . $select, true);
        }
        foreach ($this->search as $column => $value) {
            $this->_CI->db->or_like($this->alias . '.' . $column, $value, 'both', true);
        }
        $recordsFiltered = $this->_CI->db
            ->get_compiled_select("({$this->originalQuery}) `{$this->alias}`", false);
        foreach ($this->order as $column => $direction) {
            $this->_CI->db->order_by($column, $direction, true);
        }
        if ($this->limit > 0) {
            $this->_CI->db->limit($this->limit, $this->offset);
        }
        $this->data = $this->_CI->db->get()->result();
        $this->recordsFiltered = $this->_CI->db->query($recordsFiltered)->num_rows();
    }

    //--------------------------------------------------------------------

    public function getSelect(): array
    {
        return $this->select;
    }

    //--------------------------------------------------------------------

    public function getRecordsTotal(): int
    {
        return $this->recordsTotal;
    }

    //--------------------------------------------------------------------

    public function getRecordsFiltered(): int
    {
        return $this->recordsFiltered;
    }

    //--------------------------------------------------------------------

    public function getData(): array
    {
        return $this->data;
    }

    //--------------------------------------------------------------------

    public function generate(): DataTablesOutput
    {
        $this->setData();
        return new DataTablesOutput($this);
    }

}
