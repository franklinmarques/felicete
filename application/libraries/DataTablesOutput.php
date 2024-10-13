<?php

defined('BASEPATH') or exit('No direct script access allowed');

class DataTablesOutput
{

    private $dataTables;
    private $originalData = [];
    private $originalKeys = [];
    private $addedColumns = [];
    private $editedColumns = [];
    private $removedColumns = [];
    private $editedRow;
    private $addedRows = [];
    private $removedRows = [];
    private $draw = 0;
    private $recordsTotal = 0;
    private $recordsFiltered = 0;
    private $data = [];
    private $withJson = [];

    //--------------------------------------------------------------------

    public function __construct(DataTablex $dataTables)
    {
        $this->dataTables = $dataTables;
        $this->originalData = $dataTables->getData();
        $this->setDraw()
            ->setRecordsTotal()
            ->setRecordsFiltered()
            ->setOriginalKeys();
    }

    //--------------------------------------------------------------------

    public function setDraw(?int $draw = null): DataTablesOutput
    {
        $this->draw = $draw ?? intval($_REQUEST['draw'] ?? null);
        return $this;
    }

    //--------------------------------------------------------------------

    public function setRecordsTotal(?int $val = null): DataTablesOutput
    {
        $this->recordsTotal = $val ?? $this->dataTables->getRecordsTotal();
        return $this;
    }

    //--------------------------------------------------------------------

    public function setRecordsFiltered(?int $val = null): DataTablesOutput
    {
        $this->recordsFiltered = $val ?? $this->dataTables->getRecordsFiltered();
        return $this;
    }

    //--------------------------------------------------------------------

    private function setOriginalKeys(): DataTablesOutput
    {
        $data = array_column($_REQUEST['columns'], 'data');
        foreach ($this->dataTables->getSelect() as $i => $field) {
            $this->originalKeys[$field] = $data[$i] ?? $field;
        }
        return $this;
    }

    //--------------------------------------------------------------------

    public function setRow(callable $rowCallback): DataTablesOutput
    {
        $this->editedRow = $rowCallback;
        return $this;
    }

    //--------------------------------------------------------------------

    private function callEditedRow(&$row)
    {
        if (is_callable($callback = $this->editedRow)) {
            $callback($row);
        }
    }

    //--------------------------------------------------------------------

    public function addRow(callable $rowCallback, ?int $index = null): DataTablesOutput
    {
        if (is_null($index)) {
            $index = count($this->originalData);
        }
        $this->addedRows[$index] = $rowCallback;
        return $this;
    }

    //--------------------------------------------------------------------

    public function removeRow(?int $index = null): DataTablesOutput
    {
        if (is_null($index)) {
            $index = count($this->originalData) - 1;
        }
        $this->removedRows[] = $index;
        return $this;
    }

    //--------------------------------------------------------------------

    public function setColumn(string $keyName, callable $valueCallback): DataTablesOutput
    {
        $this->editedColumns[$keyName] = $valueCallback;
        return $this;
    }

    //--------------------------------------------------------------------

    public function addColumn(callable $rowCallback, ?int $offset = null): DataTablesOutput
    {
        if (is_null($offset)) {
            $offset = count($this->originalKeys);
        }
        $this->addedColumns[$offset] = $rowCallback;
        return $this;
    }

    //--------------------------------------------------------------------

    public function removeColumn(string $keyName): DataTablesOutput
    {
        $this->removedColumns[] = $keyName;
        return $this;
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        foreach ($this->originalData as $row) {
            $this->callEditedRow($row);
            $rowData = [];
            foreach ($row as $name => $value) {
                if (array_key_exists($name, $this->editedColumns)) {
                    $value = $this->editedColumns[$name]($value);
                }
                $rowData[$this->originalKeys[$name]] = $value;
            }
            foreach ($this->removedColumns as $removedName) {
                unset($rowData[$this->originalKeys[$removedName]]);
            }
            foreach ($this->addedColumns as $addedKey => $addedValue) {
                array_splice($rowData, $addedKey, 0, $addedValue($row));
            }
            $this->data[] = $rowData;
        }
        foreach ($this->removedRows as $removedIndex) {
            unset($this->data[$removedIndex]);
        }
        foreach ($this->addedRows as $addedIndex => $addedRow) {
            array_splice($this->data, $addedIndex, 0, $addedRow($this->originalData));
        }
    }

    //--------------------------------------------------------------------

    public function with(string $key, $value = null): DataTablesOutput
    {
        $this->withJson[$key] = $value;
        return $this;
    }

    //--------------------------------------------------------------------

    public function toJson()
    {
        $this->setData();
        $jsonData = [
            'draw' => $this->draw,
            'recordsTotal' => $this->recordsTotal,
            'recordsFiltered' => $this->recordsFiltered,
            'data' => $this->data,
        ];
        foreach ($this->withJson as $key => $param) {
            $jsonData[$key] = $param;
        }
        return json_encode($jsonData);
    }

}
