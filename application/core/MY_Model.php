<?php

defined('BASEPATH') or exit('No direct script access allowed');

abstract class MY_Model extends CI_Model
{

    protected $table = '';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $createdField = '';
    protected $updatedField = '';
    protected $deletedField = '';
    protected $allowedFields = [];
    protected $protectFields = true;
    protected $useTimestamps = true;
    protected $validationRules = [];
    protected $validationLabels = [];
    protected $validationMessages = [];
    protected $uploadConfig = [];
    protected $skipValidation = false;
    protected $requireAutoIncrement = false;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];
    protected $allowCallbacks = true;
    protected $tempAllowCallbacks;

    //--------------------------------------------------------------------

    public function __construct()
    {
        if (get_called_class() !== __CLASS__ and empty($this->table)) {
            die('Nome da tabela não encontrado em ' . get_class($this) . '.php');
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;
//        $this->allowedFields = array_keys($this->validationRules);

        parent::__construct();
    }

    //--------------------------------------------------------------------

    public function getTable()
    {
        return $this->table;
    }

    //--------------------------------------------------------------------

    public function setTable(string $table)
    {
        $this->table = $table;
        return $this;
    }

    //--------------------------------------------------------------------

    public function formatData($originalData = [])
    {
        if (empty($originalData)) {
            return $originalData;
        }

        $entity = str_replace(' ', '', ucwords(str_replace(['_model', '_'], ['', ' '], get_class($this))));

        require_once APPPATH . 'entities/' . $entity . '.php';

        $reflection = new ReflectionClass($entity);
        $reflectionProperty = $reflection->getProperty('casts');
        $reflectionProperty->setAccessible(true);
        $casts = $reflectionProperty->getValue(new $entity);

        foreach ($casts as &$cast) {
            if (substr($cast, 0, 1) === '?') {
                $cast = substr($cast, 1);
            }
            if (in_array($cast, ['date', 'datetime', 'time', 'timestamp', 'float', 'double', 'decimal']) == false) {
                unset($cast);
            }
        }

        if (empty($casts)) {
            return $originalData;
        }

        $originalDataObject = new ArrayObject($originalData);
        $data = $originalDataObject->getArrayCopy();

        if (is_object($originalData)) {
            $data = (object)$data;
        }

        $formatDataValues = function ($data, $casts) use (&$formatDataValues) {
            foreach ($data as $key => &$value) {
                if (is_array($value) or is_object($value)) {
                    $formatDataValues($value, $casts);
                    continue;
                }

                $type = $casts[$key] ?? null;

                if (strlen($value) == 0 or is_null($type)) {
                    continue;
                }

                switch ($type) {
                    case 'date':
                    case 'datetime':
                        if (strpos($value, '-') !== false) {
                            $value = preg_replace('/^(\d+)-(\d+)-(\d+)( (\d+):(\d+))?/', '$3/$2/$1 $4$5', $value);
                        }
                        break;
                    case 'time':
                    case 'timestamp':
                        $value = substr($value, 0, strrchr($value, ':'));
                        break;
                    case 'float':
                    case 'double':
                        $value = str_replace('.', ',', $value);
                        break;
                    case 'decimal':
                        $value = number_format($value, 2, ',', '.');
                }
            }
        };

        $formatDataValues($data, $casts);

        return $data;
    }

    //--------------------------------------------------------------------

    public function find($id = null)
    {
        if ($this->tempAllowCallbacks) {
            $this->trigger('beforeFind', ['id' => $id]);
        }

        if (is_array($id)) {
            $row = $this->db
                ->where_in($this->table . '.' . $this->primaryKey, $id)
                ->get($this->table)
                ->result();
        } elseif (is_numeric($id) || is_string($id)) {
            $row = $this->db
                ->where($this->table . '.' . $this->primaryKey, $id)
                ->get($this->table)
                ->row();
        } else {
            $row = $this->db
                ->get($this->table)
                ->result();
        }

        if ($this->tempAllowCallbacks) {
            $row = $this->trigger('afterFind', ['id' => $id, 'data' => $row]);
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;

        return $row['data'];
    }

    //--------------------------------------------------------------------

    public function findOne($id = null)
    {
        if ($this->tempAllowCallbacks) {
            $this->trigger('beforeFind', ['id' => $id]);
        }

        if (is_array($id)) {
            $row = $this->db
                ->where_in($this->table . '.' . $this->primaryKey, $id)
                ->get($this->table)
                ->row();
        } elseif (is_numeric($id) || is_string($id)) {
            $row = $this->db
                ->where($this->table . '.' . $this->primaryKey, $id)
                ->get($this->table)
                ->row();
        } else {
            $row = $this->db
                ->get($this->table)
                ->row();
        }

        if ($this->tempAllowCallbacks) {
            $row = $this->trigger('afterFind', ['id' => $id, 'data' => $row]);
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;

        return $row['data'];
    }

    //--------------------------------------------------------------------

    public function findOrFail($id = null)
    {
        $data = $this->findOne($id);
        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum registro encontrado.']));
        }
        return $data;
    }

    //--------------------------------------------------------------------

    public function findAll(int $limit = null, int $offset = 0)
    {
        if ($this->tempAllowCallbacks) {
            $this->trigger('beforeFind', ['limit' => $limit, 'offset' => $offset]);
        }

        if (!is_null($limit)) {
            $this->db->limit($limit);
        }

        if (!empty($offset)) {
            $this->db->limit($offset);
        }

        $row = $this->db->get($this->table)->result();

        if ($this->tempAllowCallbacks) {
            $row = $this->trigger('afterFind', ['data' => $row, 'limit' => $limit, 'offset' => $offset]);
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;

        return $row['data'];
    }

    //--------------------------------------------------------------------

    public function first()
    {
        $row = $this->db->get($this->table)->row();

        if ($this->tempAllowCallbacks) {
            $row = $this->trigger('afterFind', ['data' => $row]);
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;

        return $row['data'];
    }

    //--------------------------------------------------------------------

    public function firstOrFail()
    {
        $data = $this->first();
        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum registro encontrado.']));
        }
        return $data;
    }

    //--------------------------------------------------------------------

    public function findColumn(string $columnName, $columnKey = null, string $defaultValue = '')
    {
        if ($this->tempAllowCallbacks) {
            $this->trigger('beforeFind', ['columnName' => $columnName, 'columnKey' => $columnKey]);
        }


        if (strpos($columnName, ',') !== false or strpos($columnKey, ',') !== false) {
            $class = get_called_class();
            throw new InvalidArgumentException("Parâmetro inválido em {$class}::findColumn()");
        }

        $resultSet = $this->db
            ->select($columnKey)
            ->select($columnName)
            ->order_by($this->table . '.' . $columnName, 'asc')
            ->get($this->table)
            ->result_array();

        if ($this->tempAllowCallbacks) {
//            $row = $this->trigger('afterFind', ['data' => $resultSet, 'columnName' => $columnName, 'columnKey' => $columnKey]);
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;

        if ($defaultValue) {
            $defaultValue = ['' => $defaultValue];
        } else {
            $defaultValue = [];
        }

        return array_filter($defaultValue + array_column($resultSet, $columnName, $columnKey));
    }

    //--------------------------------------------------------------------

    public function skipValidation(bool $skip = true)
    {
        $this->skipValidation = $skip;

        return $this;
    }

    //--------------------------------------------------------------------

    public function disableUseTimestamps(bool $use = false)
    {
        $this->useTimestamps = !$use;

        return $this;
    }

    //--------------------------------------------------------------------

    public function requireAutoIncrement(bool $required = true)
    {
        $this->requireAutoIncrement = $required;

        return $this;
    }

    //--------------------------------------------------------------------

    public function getUploadConfig(): array
    {
        return $this->uploadConfig;
    }

    //--------------------------------------------------------------------

    public function setUploadConfig(array $config = [])
    {
        $this->uploadConfig = $config;
    }

    //--------------------------------------------------------------------

    public function getValidationRules(array $options = []): array
    {
        $rules = $this->validationRules;

        if (isset($options['except'])) {
            $rules = array_diff_key($rules, array_flip($options['except']));
        } elseif (isset($options['only'])) {
            $rules = array_intersect_key($rules, array_flip($options['only']));
        }

        return $rules;
    }

    //--------------------------------------------------------------------

    public function setValidationRules(array $validationRules, bool $reset = false)
    {
        if ($reset) {
            $this->validationRules = $validationRules;
        } else {
            foreach ($validationRules as $field => $validationRule) {
                $this->setValidationRule($field, $validationRule);
            }
        }
    }

    //--------------------------------------------------------------------

    public function setValidationRule(string $field, $rules)
    {
        if (is_array($rules)) {
            $rules = implode('|', $rules);
        }

        if (strlen($rules) > 0) {
            $this->validationRules[$field] = $rules;
        } else {
            $reflection = new ReflectionClass(get_called_class());

            $reflectionProperty = $reflection->getProperty('validationRules');
            $reflectionProperty->setAccessible(true);
            $propertyValidationRules = $reflectionProperty->getValue(new static);

            if (in_array($field, $propertyValidationRules)) {
                $this->validationRules[$field] = $propertyValidationRules[$field];
            } else {
                unset($this->validationRules[$field]);
            }
        }
    }

    //--------------------------------------------------------------------

    public function setValidationLabels(array $validationLabels)
    {
        $this->validationLabels = $validationLabels;
    }

    //--------------------------------------------------------------------

    public function setValidationLabel(string $field, string $label)
    {
        unset($this->validationLabels[$field]);
        $this->validationLabels[$field] = $label;
    }

    //--------------------------------------------------------------------

    public function setValidationMessages(array $validationMessages)
    {
        $this->validationMessages = $validationMessages;
    }

    //--------------------------------------------------------------------

    public function setValidationMessage(string $field, array $fieldMessages)
    {
        $this->validationMessages[$field] = $fieldMessages;
    }

    //--------------------------------------------------------------------

    public function validate($data): bool
    {
        if ($this->skipValidation === true || empty($this->validationRules)) {
            return true;
        }

        if ($this->load->is_loaded('form_validation') === false) {
            $this->load->library('form_validation');
        }

        if ($data instanceof Entity) {
            $data = $data->toArray();
        } elseif (is_object($data)) {
            $data = (array)$data;
        }

        $this->form_validation->set_data($data);

        $validationRules = array_intersect_key($this->validationRules, $data);

        $autoIncrementValue = null;
        if ($this->useAutoIncrement === true and $this->requireAutoIncrement === false) {
            $autoIncrementValue = trim($data->{$this->primaryKey} ?? ($data[$this->primaryKey] ?? null));

            if (empty($autoIncrementValue)) {
                unset($validationRules[$this->primaryKey]);
            }
        }

        $config = [];

        if ($this->useTimestamps) {
            if (empty($autoIncrementValue) and $this->createdField and !array_key_exists($this->createdField, $data)) {
                unset($validationRules[$this->createdField]);
            } elseif ($autoIncrementValue and $this->updatedField and !array_key_exists($this->updatedField, $data)) {
                unset($validationRules[$this->updatedField]);
            }
        }

        foreach ($validationRules as $field => $rules) {
            $config[] = [
                'field' => $field,
                'label' => $this->validationLabels[$field] ?? $field,
                'rules' => $rules
            ];
        }

        $this->form_validation->set_rules($config);

        foreach ($this->validationMessages as $lang => $message) {
            $this->form_validation->set_message($lang, $message);
        }

        return $this->form_validation->run();
    }

    //--------------------------------------------------------------------

    public function allowCallbacks(bool $val = true)
    {
        $this->tempAllowCallbacks = $val;

        return $this;
    }

    //--------------------------------------------------------------------

    public function save($data)
    {
        if (empty($data)) {
            return true;
        }

        if (is_object($data) && !empty($data->{$this->primaryKey})) {
            $response = $this->update($data->{$this->primaryKey}, $data);
        } elseif (is_array($data) && !empty($data[$this->primaryKey])) {
            $response = $this->update($data[$this->primaryKey], $data);
        } else {
            $response = $this->insert($data, false);

            if ($response !== false) {
                $response = true;
            }
        }

        return $response;
    }

    //--------------------------------------------------------------------

    public function saveOrFail($data)
    {
        $id = $this->idValue($data);
        if (!empty($id)) {
            return $this->updateOrFail($id, $data);
        }
        return $this->insertOrFail($data);
    }

    //--------------------------------------------------------------------

    protected function idValue($data)
    {
        if (is_object($data) && isset($data->{$this->primaryKey})) {
            return $data->{$this->primaryKey};
        }

        if (is_array($data) && isset($data[$this->primaryKey])) {
            return $data[$this->primaryKey];
        }

        return null;
    }

    //--------------------------------------------------------------------

    public function insert($data = null, bool $returnID = true)
    {
        if (empty($data)) {
            $class = get_called_class();
            throw new InvalidArgumentException("Conjunto de dados vazio em {$class}::insert()");
        }

        $this->insertID = 0;

        $insertID = 0;

        if ($data instanceof Entity) {
            $data = $data->toArray();
        } elseif (is_object($data)) {
            $data = (array)$data;
        }

        if ($this->useAutoIncrement === true and $this->requireAutoIncrement === false) {
            if (is_object($data)) {
                unset($data->{$this->primaryKey});
            } elseif (is_array($data)) {
                unset($data[$this->primaryKey]);
            }
        }

        if ($this->skipValidation === false) {
            if ($this->validate($data) === false) {
                return false;
            }
        }

        $originalData = $data;

        if ($this->useTimestamps and $this->createdField and !array_key_exists($this->createdField, $data)) {
            $data[$this->createdField] = date('Y-m-d H:i:s');
        }

        if ($this->tempAllowCallbacks) {
            $data = $this->trigger('beforeInsert', ['data' => $data]);
        }

        $result = $this->uploadFiles($data);

        if ($result) {
            $result = $this->db->insert($this->table, $data['data']);
        }

        if ($result) {
            $insertID = $this->db->insert_id();
        } else {
//			$this->deleteFiles($data);
        }

        if ($this->tempAllowCallbacks) {
            $this->trigger('afterInsert', ['id' => $insertID, 'data' => $originalData, 'result' => $result]);
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;

        if ($result == false) {
            return false;
        }

        $this->insertID = $insertID;

        return $returnID ? $this->insertID : true;
    }

    //--------------------------------------------------------------------

    public function insertOrFail($data = null)
    {
        if ($this->insert($data, false) == false) {
            exit(json_encode(['erro' => $this->errors()]));
        }
        http_response_code(201);
        return json_encode(['status' => true]);
//        return true;
    }

    //--------------------------------------------------------------------

    public function insertBatch(array $set = null, bool $escape = null, int $batchSize = 100)
    {
        if (is_array($set) && $this->skipValidation === false) {
            if (count($set) > $batchSize and $batchSize > 0) {
                $set = array_slice($set, 0, $batchSize);
            }

            foreach ($set as $row) {
                if ($this->validate($row) === false) {
                    return false;
                }
            }
        }

        return $this->db->insert_batch($this->table, $set, $escape);
    }

    //--------------------------------------------------------------------

    public function update($id = null, $data = null): bool
    {
        if (empty($data)) {
            $class = get_called_class();
            throw new InvalidArgumentException("Conjunto de dados vazio em {$class}::update()");
        }

        if (is_numeric($id) || is_string($id)) {
            $id = [$id];
        }

        if ($data instanceof Entity) {
            $data = $data->toArray();
        } elseif (is_object($data)) {
            $data = (array)$data;
        }

        if ($this->skipValidation === false) {
            if ($this->validate($data) === false) {
                return false;
            }
        }

        if ($this->uploadConfig) {
            $oldData = $this->db->where_in($this->primaryKey, $id)->get($this->table)->result_array();
        } else {
            $oldData = null;
        }

        $originalData = $data;

        if ($this->useTimestamps and $this->updatedField and !array_key_exists($this->updatedField, $data)) {
            $data[$this->updatedField] = date('Y-m-d H:i:s');
        }

        if ($this->tempAllowCallbacks) {
            $data = $this->trigger('beforeUpdate', ['id' => $id, 'data' => $data]);
        }

        $result = $this->uploadFiles($data);

        if ($result) {
            $result = $this->db->where_in($this->primaryKey, $data['id'])->update($this->table, $data['data']);
        }

        if ($result and $oldData) {
//			$result = $this->deleteFiles($oldData);

            if ($result == false) {
                $this->db->update_batch($this->table, $oldData, $this->primaryKey);
            }
        }

        if ($result == false) {
            $this->deleteFiles($data);
        }

        if ($this->tempAllowCallbacks) {
            $this->trigger('afterUpdate', ['id' => $id, 'data' => $originalData, 'result' => $result]);
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;

        return $result;
    }

    //--------------------------------------------------------------------

    public function updateOrFail($id = null, $data = null)
    {
        if ($this->update($id, $data) == false) {
            exit(json_encode(['erro' => $this->errors()]));
        }
        return json_encode(['status' => true]);
//        return true;
    }

    //--------------------------------------------------------------------

    public function updateBatch(array $set = null, string $index = null, int $batchSize = 100)
    {
        if (is_array($set) && $this->skipValidation === false) {
            if (count($set) > $batchSize and $batchSize > 0) {
                $set = array_slice($set, 0, $batchSize);
            }

            foreach ($set as $row) {
                if ($this->validate($row) === false) {
                    return false;
                }
            }
        }
        if (empty($set)) {
            return true;
        }
        return $this->db->update_batch($this->table, $set, $index);
    }

    //--------------------------------------------------------------------

    public function replace($data = null)
    {
        if (!empty($data) && $this->skipValidation === false) {
            if ($this->validate($data) === false) {
                return false;
            }
        }

        return $this->db->replace($this->table, $data);
    }

    //--------------------------------------------------------------------

    public function getInsertID()
    {
        return $this->insertID;
    }

    //--------------------------------------------------------------------

    public function delete($id = null)
    {
        if (!empty($id) && (is_numeric($id) || is_string($id))) {
            $id = [$id];
        }

        if ($this->uploadConfig) {
            $data = $this->db->where_in($this->primaryKey, $id)->get($this->table)->result_array();
        } else {
            $data = null;
        }

        if ($this->tempAllowCallbacks) {
            $this->trigger('beforeDelete', ['id' => $id, 'purge' => false]);
        }

        if (!empty($id)) {
            $this->db->where_in($this->primaryKey, $id);
        }

        $result = $this->db->delete($this->table);

        if ($result and $data) {
            $result = $this->deleteFiles($data);

            if ($result == false) {
                $this->db->insert_batch($this->table, $data);
            }
        }

        if ($this->tempAllowCallbacks) {
            $this->trigger('afterDelete', ['id' => $id, 'purge' => false, 'result' => $result, 'data' => null]);
        }

        $this->tempAllowCallbacks = $this->allowCallbacks;

        return $result;
    }

    //--------------------------------------------------------------------

    public function deleteOrFail($id = null)
    {
        if ($this->delete($id) == false) {
            exit(json_encode(['erro' => $this->errors()]));
        }
        return json_encode(['status' => true]);
//        return true;
    }

    //--------------------------------------------------------------------

    protected function uploadFiles(&$data): bool
    {
        $files = [];

        foreach ($this->uploadConfig as $field => $config) {
            if (!empty($_FILES[$field]['tmp_name'])) {
                $config['file_name'] = $config['file_name'] ?? $_FILES[$field]['name'];
                $files[$field] = $config;
            }
        }

        if (empty($files)) {
            return true;
        }

        $uploadedFiles = [];
        $error = false;
        foreach ($files as $field => $config) {
            $this->load->library('upload', $config, $field);

            if ($this->$field->do_upload($field)) {
                $data['data'][$field] = $this->$field->data()['file_name'];
                $uploadedFiles[$field] = $config['upload_path'];
            } else {
                $error = true;
                break;
            }
        }

        if ($error) {
            foreach ($uploadedFiles as $file => $path) {
//				unlink($path . $file);
//				unset($data['data'][$field]);
            }
            return false;
        }

        return true;
    }

    //--------------------------------------------------------------------

    protected function deleteFiles(&$data): bool
    {
        if (!empty($data['data']) == false or empty($this->uploadConfig)) {
            return true;
        }

        $error = false;

        $tempFiles = [];
        /*print_r($data['data']);exit;
        if (count($data['data']) === count($data['data'], COUNT_RECURSIVE)) {
            $data['data'] = [$data['data']];
        }*/

        $originalData = $data['data'];

        foreach ($this->uploadConfig as $field => $config) {
            $fileGroup = array_filter(array_column($data['data'], $field));
//			var_dump([$field, $data['data']]);exit;
            foreach ($fileGroup as $file) {
                $filePath = $config['upload_path'] . $file;
                if (file_exists($filePath)) {
                    $tempFiles[$filePath] = tmpfile();
                    fwrite($tempFiles[$filePath], file_get_contents($filePath));

                    $error = @unlink($filePath) !== true;
                }

                if ($error) {
                    break 2;
                }
            }

            foreach ($data['data'] as &$row) {
                if (isset($row[$field])) {
                    $row[$field] = null;
                }
            }
        }
        if ($error) {
            foreach ($tempFiles as $oldPath => $tempFile) {
                copy(stream_get_meta_data($tempFile)['uri'], $oldPath);
            }

            $data['data'] = $originalData;
//            var_dump(['5' => $data['data']]);
            return false;
        }

        return true;
    }

    //--------------------------------------------------------------------

    protected function trigger(string $event, array $data)
    {
        if (!isset($this->{$event}) || empty($this->{$event})) {
            return $data;
        }

        foreach ($this->{$event} as $callback) {
            if (!method_exists($this, $callback)) {
                $class = get_called_class();
                throw new BadMethodCallException("Método não encontrado: {$class}::{$callback}()");
            }

            $data = $this->{$callback}($data);
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function errors(bool $forceDB = false)
    {
        if ($forceDB === false && $this->skipValidation === false) {
            $errors = '';

            if ($this->load->is_loaded('form_validation')) {
                $errors = $this->form_validation->error_string(' ', ' ');
            }

            if ($this->load->is_loaded('upload')) {
                $uploadErrors = [];
                foreach ($this->uploadConfig as $field => $config) {
                    $uploadErro = $this->$field->display_errors(' ', ' ');
                    if ($uploadErro) {
                        $uploadErrors[$field] = $uploadErro;
                    }
                }
                if ($uploadErrors) {
                    $errors = $uploadErrors;
                }
            }

            if (!empty($errors)) {
                return $errors;
            }
        }

        return $error['message'] ?? null;
    }

    //--------------------------------------------------------------------

    public function __isset(string $name): bool
    {
        if (property_exists($this, $name)) {
            return true;
        } elseif (isset($this->db->$name)) {
            return true;
        } elseif (isset($this->builder()->$name)) {
            return true;
        }

        return false;
    }

    //--------------------------------------------------------------------

    public function __call(string $name, array $params)
    {
        $result = null;

        if (method_exists($this->db, $name)) {
            $result = $this->db->$name(...$params);
        }

        if ($result instanceof CI_DB_result) {
            return $result;
        }

        return $this;
    }

    //--------------------------------------------------------------------

    public static function __callStatic(string $name, array $params = [])
    {
        $class = get_called_class();

        if (method_exists($class, $name)) {
            return static::$$name(...$params);
        }

        if (property_exists($class, $name)) {
            if ($params) {
                return static::$$name[$params[0]] ?? null;
            }
            return static::$$name;
        }

        throw new BadMethodCallException("Método não encontrado: {$class}::{$name}()");
    }

}
