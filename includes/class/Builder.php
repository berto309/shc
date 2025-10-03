<?php 
$servername = "localhost";
$username = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret user" : "root";
$password = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret password" : "";
$dbname = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret db" : "shc";

define("PER_PAGE", 10);
define("CURRENT_PAGE", 1);

class Database {
    private $pdo;
    private $stmt;

    
    public function __construct($servername, $dbname, $username, $password) {
        $dsn = "mysql:host=$servername;dbname=$dbname;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $this->pdo = new PDO($dsn, $username, $password, $options);
    }

    public function query($sql, $params = []) {
        $this->stmt = $this->pdo->prepare($sql);
        $this->stmt->execute($params);

        return $this->stmt;
    }

    public function fetchAll() {
        return $this->stmt->fetchAll();
    }

    public function fetch() {
        return $this->stmt->fetch();
    }

    public function rowCount(): int {
        return $this->stmt->rowCount();
    }

    public function lastInsertId(): int
    {
        return $this->pdo->lastInsertId();
    }
}


$db = new Database(
    servername: $servername,
    dbname: $dbname,
    username: $username,
    password: $password
);

class Builder {

    protected $pdo;
    protected $table;
    protected $columns = '*';
    protected $conditions = [];
    protected $orConditions = [];
    protected $bindings = [];
    protected $limit;
    protected $offset;
    protected $joins = [];
    protected $searchColumns = [];
    protected $searchTerm;
    protected $groupBy = [];
    protected $having = [];
    protected $order;
    protected $relations = [];
    protected $totalRecords = 0;
    protected $currentPage = 1;
    protected $perPage = 10;

    public function __construct(Database $database) {
        $this->pdo = $database;
    }

    public function table(string $table) {
        
        $this->table = $table;
        return $this;
    }

    public function select($columns = '*') {
        $this->columns = is_array($columns) ? implode(', ', $columns) : $columns;
        return $this;
    }

    public function where(string $column, string $operator = '=', mixed $value = null) {
       
        if ($operator === null && $value === null) {
            $operator = '=';
            $value = $column;
        } elseif ($value === null) {
            $value = $operator;
            $operator = '=';
        }
       
        if ($value instanceof Builder) {
            $this->conditions[] = "$column $operator ({$value->toSql()})";
            $this->bindings = array_merge($this->bindings, $value->getBindings());

        } else {
            if (count($this->conditions) > 0) {
                $this->conditions[] = " AND $column $operator ? ";
            } else {
                $this->conditions[] = " $column $operator ?";
            }
            
            $this->bindings[] = $value;
        }

        return $this;
    }

  
    public function exists() {

        $sql = "";
        if ($this->conditions) {
            $sql .= ' WHERE ' . implode(' ', $this->conditions);
        }

        if ($this->orConditions) {
            $sql .= ' OR ' . implode(' ', $this->orConditions);
        }

        
        $sql = sprintf("SELECT EXISTS(SELECT 1 FROM %s %s) as `exists`", $this->table, $sql);
    
        $stmt = $this->pdo->query($sql, $this->bindings);
        return (bool) $stmt->fetchColumn();
    }
 

    public function orWhere(string $column, string $operator = '=', $value = null) {
        if (is_null($value)) {
            $value = $operator;
            $operator = '=';
        }

        if (count($this->orConditions) > 0) {
            $this->orConditions[] = " OR $column $operator ? ";
        } else {
            $this->orConditions[] = " $column $operator ?";
        }
        
        $this->bindings[] = $value;

        return $this;
    }

    public function when($condition, callable $callback, callable $default = null) {
        if ($condition) {
            return $callback($this);
        } elseif ($default) {
            return $default($this);
        }

        return $this;
    }

    // public function when($condition, callable $callback) {
    //     if ($condition) {
    //         return $callback($this);
    //     }

    //     return $this;
    // }
 

    public function whereIn($column, $values) {
        if ($values instanceof Builder) {
            $this->conditions[] = "$column IN ({$values->toSql()})";
            $this->bindings = array_merge($this->bindings, $values->getBindings());
        } else {
            $placeholders = implode(', ', array_fill(0, count($values), '?'));
            if(count($this->conditions) > 0) {
                $this->conditions[] = " AND $column IN ($placeholders) ";
            } else {
                $this->conditions[] = "$column IN ($placeholders) ";
            }
            $this->bindings = array_merge($this->bindings, $values);
        }
        return $this;
    }

    public function whereBetween($column, $values) {
        $this->conditions[] = "$column BETWEEN ? AND ?";
        $this->bindings = array_merge($this->bindings, $values);
        return $this;
    }

    public function whereDate($column, $operator, $value) {
        $this->conditions[] = "DATE($column) $operator ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function whereMonth($column, $operator, $value) {
        $this->conditions[] = "MONTH($column) $operator ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function whereYear($column, $operator, $value) {
        $this->conditions[] = "YEAR($column) $operator ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function whereNull($column) {
        
        if(count($this->conditions) > 0) {

            $this->conditions[] = " AND $column IS NULL";

        } else {

            $this->conditions[] = " WHERE $column IS NULL";

        }
        
        return $this;
    }

    public function orWhereNull($column) {
        $this->conditions[] = "OR $column IS NULL";
        return $this;
    }

    public function whereNotNull($column) {

        if(count($this->conditions) > 0) {

            $this->conditions[] = "AND $column IS NOT NULL";

        } else {

            $this->conditions[] = " WHERE $column IS NOT NULL ";
        }

        return $this;
    }


    public function groupBy($columns) {
        $this->groupBy = is_array($columns) ? $columns : func_get_args();
        return $this;
    }

    public function having($column, $operator = null, $value = null) {
        if ($operator === null && $value === null) {
            $operator = '=';
            $value = $column;
            $column = 'id';
        } elseif ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        if ($value instanceof Builder) {
            $this->having[] = "$column $operator ({$value->toSql()})";
            $this->bindings = array_merge($this->bindings, $value->getBindings());
        } else {
            $this->having[] = "$column $operator ?";
            $this->bindings[] = $value;
        }

        return $this;
    }

    public function join($table, $first, $operator, $second, $type = 'INNER') {
        if ($second instanceof Builder) {
            $this->joins[] = "$type JOIN ($second->toSql()) AS $table ON $first $operator $second";
            $this->bindings = array_merge($this->bindings, $second->getBindings());
        } else {
            $this->joins[] = "$type JOIN $table ON $first $operator $second";
        }
        return $this;
    }

    public function search(array $columns, string $term): self
    {
        $this->searchColumns = $columns;
        $this->searchTerm = $term;

        $searchClauses = [];

        foreach ($columns as $column) {
            $searchClauses[] = "$column LIKE ?";
        }

        $this->conditions[] = '(' . implode(' OR ', $searchClauses) . ')';
       
        
        
        foreach ($columns as $index => $column) {
            $this->bindings[] = '%' . $term . '%';
        }


        return $this;
    }


    public function limit(int $limit, int $offset = 0) {
        $this->limit = $limit;
        $this->offset = $offset;
        return $this;
    }

    public function take(int $limit) {
        return $this->limit($limit);
    }

    public function first()
    {
        $this->limit(1);
        $records = $this->get();
        return $records ? $records[0] : null;
    }

    public function firstOrFail()
    {
        $record = $this->first();

        if(!$record) {
            throw new Exception('No record found');
        }

        return $record;
    }

    public function find(int $id, string $primaryKey = 'id')    
    {
        return $this->where($primaryKey, '=', $id)->first();
    }

    public function findOrFail($id, $primaryKey = 'id')
    {
        $record = $this->find($id, $primaryKey);

        if (!$record) {
            throw new Exception('No record found.');
        }
    }

    public function orderBy(string $column = 'id', string $direction = 'ASC') {
        $this->order = "ORDER BY $column $direction";
        return $this;
    }

    public function with($relations) {
        $this->relations = is_array($relations) ? $relations : func_get_args();
        return $this;
    }

    public function get() {
        $sql = $this->toSql();
        $this->pdo->query($sql, $this->bindings);
        $results = $this->pdo->fetchAll();

        if ($this->relations) {
            $this->eagerLoadRelations($results);
        }

        return $results;
    }

    public function count() {
        $sql = "SELECT COUNT(*) as count FROM $this->table";

        if ($this->joins) {
            $sql .= ' ' . implode(' ', $this->joins);
        } 

        if ($this->conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $this->conditions);
        }

        if ($this->orConditions) {
            $sql .= ' OR ' . implode(' ', $this->orConditions);
        }


        if ($this->groupBy) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groupBy);
        }

        if ($this->having) {
            $sql .= ' HAVING ' . implode(' AND ', $this->having);
        }

        $this->pdo->query($sql, $this->bindings);
        $result = $this->pdo->fetch();
        return $result['count'];
    }

    public function sum($column) {
        $sql = "SELECT IFNULL(SUM($column), 0) as sum FROM $this->table";

        if ($this->joins) {
            $sql .= ' ' . implode(' ', $this->joins);
        }

        if ($this->conditions) {
            $sql .= ' WHERE ' . implode(' ', $this->conditions);
        }

        if ($this->orConditions) {
            $sql .= ' OR ' . implode(' ', $this->orConditions);
        }

        if ($this->groupBy) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groupBy);
        }

        if ($this->having) {
            $sql .= ' HAVING ' . implode(' AND ', $this->having);
        }

        $this->pdo->query($sql, $this->bindings);
        $result = $this->pdo->fetch();
        return $result['sum'];
    }

    public function toSql() {

            $sql = "SELECT $this->columns FROM $this->table";
    
            if ($this->joins) {
                $sql .= ' ' . implode(' ', $this->joins);
            }
    
            if ($this->conditions) {
                $sql .= ' WHERE ' . implode(' ', $this->conditions);
            }
    
            if ($this->orConditions) {
                $sql .= ' OR ' . implode(' ', $this->orConditions);
            }
    
            if ($this->groupBy) {
                $sql .= ' GROUP BY ' . implode(', ', $this->groupBy);
            }
    
            if ($this->having) {
                $sql .= ' HAVING ' . implode(' AND ', $this->having);
            }
    
            if ($this->order) {
                $sql .= ' ' . $this->order;
            }
    
            if ($this->limit !== null) {
                $sql .= " LIMIT " . $this->limit;
            }
            
            if ($this->offset !== null) {
                $sql .= " OFFSET " . $this->offset;
            }
    
            return $sql;
    
    }

    public function getBindings() {
        return $this->bindings;
    }

    protected function eagerLoadRelations(&$results) {
        foreach ($this->relations as $relation) {
            if (method_exists($this->tableInstance, $relation)) {
                $relationInstance = $this->tableInstance->$relation();

                $keys = array_column($results, $relationInstance->localKey);
                $relatedResults = $relationInstance->getResults($keys);

                foreach ($results as &$result) {
                    $result->{$relation} = array_filter($relatedResults, function ($relatedResult) use ($relationInstance, $result) {
                        return $relatedResult[$relationInstance->foreignKey] == $result[$relationInstance->localKey];
                    });
                }
            }
        }
    }

    /**
     * insert record into db an return last insert id
     */
    public function insert(array $data) {
        $columns = implode(', ', array_keys($data));
        $values = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $this->table ($columns) VALUES ($values)";
        $this->pdo->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function firstOrCreate(array $attributes, array $values = []) {
        // Set the search conditions
        foreach ($attributes as $column => $value) {
            $this->where($column, '=', $value);
        }
        
        // Check if the record exists
        $record = $this->first();
    
        if ($record) {
            return $record;
        }
    
        // If not, create a new record with attributes + additional values
        $this->insert(array_merge($attributes, $values));
        
        foreach ($attributes as $column => $value) {
            $this->where($column, '=', $value);
        }

        return $this->first();
    }
    
    public function updateOrCreate(array $attributes, array $values = []) {
        // Set search conditions from attributes
        foreach ($attributes as $column => $value) {
            $this->where($column, '=', $value);
        }
    
        // Try to fetch the record
        $record = $this->first();
    
        if ($record) {
            // Update the existing record
            $this->where('id', '=', $record['id'])->update($values);
        } else {
            // Create a new record with attributes + additional values
            $this->insert(array_merge($attributes, $values));
        }
        
        // Return the record (updated or created)
        foreach ($attributes as $column => $value) {
            $this->where($column, '=', $value);
        }

        return $this->first();
    }
    

    // public function upsert($data, $uniqueColumns, $updateColumns) {
    //     if (empty($data)) {
    //         throw new InvalidArgumentException("Data array can not be empty.");
    //     }
        
    //     $columns = implode(', ', array_keys($data));
    //     $placeholders = implode(', ', array_fill(0, count($data), '?'));
    //     $updateColumns = implode(', ', array_map(function($col) {
    //         return "$col = VALUES($col)";
    //     }, array_keys($data)));
    //     $sql = "INSERT INTO $this->table ($columns) VALUES ($placeholders) ON DUPLICATE KEY UPDATE $updateColumns";
    //     $this->pdo->query($sql, array_values($data));
    //     return $this->pdo->rowCount();
    // }

    public function fwhereIn($column, $values) {
        if ($values instanceof Builder) {
            $this->conditions[] = "$column IN ({$values->toSql()})";
            $this->bindings = array_merge($this->bindings, $values->getBindings());
        } else {
            $placeholders = implode(', ', array_fill(0, count($values), '?'));
            $this->conditions[] = "$column IN ($placeholders) ";
            $this->bindings = array_merge($this->bindings, $values);
        }
        return $this;
    }

    // public function upsert(array $data, array $uniqueColumns, array $updateColumns) {
    //     if (empty($data)) {
    //         throw new InvalidArgumentException("Data array cannot be empty.");
    //     }

    //     $columns = array_keys($data[0]);
    //     $placeholders = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';
    //     $updates = implode(', ', array_map(function ($col) {
    //         return "$col = VALUES($col)";
    //     }, $updateColumns));

    //     $sql = sprintf(
    //         "INSERT INTO %s (%s) VALUES %s ON DUPLICATE KEY UPDATE %s",
    //         $this->table,
    //         implode(', ', $columns),
    //         implode(', ', array_fill(0, count($data), $placeholders)),
    //         $updates
    //     );

    //     $values = [];
    //     foreach ($data as $row) {
    //         $values = array_merge($values, array_values($row));
    //     }

    //     $this->bindings = $values;
    //     $this->pdo->query($sql, $values);


    //     return $this;
    // }

   
       public function upsert(array $rows, array $uniqueKeys) {
        if (empty($rows)) {
            throw new InvalidArgumentException("Values array cannot be empty.");
        }

        $columns = array_keys($rows[0]);
        $placeholders = array_fill(0, count($columns), '?');
        $updateColumns = array_map(function($column) {
            return "$column = VALUES($column)";
        }, $columns);

        $values = [];
        foreach ($rows as $row) {
            $values = array_merge($values, array_values($row));
        }

        $rowPlaceholders = [];
        foreach ($rows as $row) {
            $rowPlaceholders[] = '(' . implode(', ', $placeholders) . ')';
        }

        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES %s ON DUPLICATE KEY UPDATE %s",
            $this->table,
            implode(', ', $columns),
            implode(', ', $rowPlaceholders),
            implode(', ', $updateColumns)
        );

        $this->pdo->query($sql, $values);
        
        return $this;
    }

    public function bulkInsert($data, $insertIgnore = false) {
        if (empty($data)) {
            return 0;
        }

        $columns = implode(', ', array_keys($data[0]));
        $placeholders = implode(', ', array_fill(0, count($data[0]), '?'));
        $values = [];
        foreach ($data as $row) {
            $values = array_merge($values, array_values($row));
        }
        $placeholders = implode('), (', array_fill(0, count($data), $placeholders));
        if($insertIgnore){
            $sql = "INSERT IGNORE INTO $this->table ($columns) VALUES ($placeholders)";
        } else {
            $sql = "INSERT INTO $this->table ($columns) VALUES ($placeholders)";
        }

        $sql = "INSERT INTO $this->table ($columns) VALUES ($placeholders)";
        $this->pdo->query($sql, $values);
        return $this->pdo->rowCount();
    }

    public function sync($pivotTable, $relatedKeyValue,  $relatedIds, $foreignKey, $relatedKey, $additionalAttributes = []) {
        // Get the current related IDs
        $currentRelatedIds = $this->getCurrentRelatedIds($pivotTable, $foreignKey, $relatedKey, $relatedKeyValue);
        // Determine the IDs to add and the IDs to remove
        $idsToAdd = array_diff($relatedIds, $currentRelatedIds);
        $idsToRemove = array_diff($currentRelatedIds, $relatedIds);
        $idsToUpdate = array_intersect($relatedIds, $currentRelatedIds);
    
        
        // Add the new relations
        if (!empty($idsToAdd)) {
            $data = [];
            foreach ($idsToAdd as $id) {
                $record = array_merge([$foreignKey => $relatedKeyValue, $relatedKey => $id], $additionalAttributes);
                $data[] = $record;
            }
            $this->table($pivotTable)->bulkInsert($data);
        }

        // Update the existing relations
        if ($additionalAttributes != []) {
            foreach ($idsToUpdate as $id) {
                $this->updateExistingPivot($pivotTable, $foreignKey, $relatedKey, $this->table, $id, $additionalAttributes);
            }
        }

        // Remove the old relations
        if (!empty($idsToRemove)) {
            $placeholders = implode(', ', array_fill(0, count($idsToRemove), '?'));
            $sql = "DELETE FROM $pivotTable WHERE $foreignKey = ? AND $relatedKey IN ($placeholders)";
            $bindings = array_merge([$relatedKeyValue], $idsToRemove);
            $this->pdo->query($sql, $bindings);
        }
    }

    // Sync Pivot Table Example without detaching existing records
// $relatedIds = [1, 2, 3]; // IDs of related records
// $queryBuilder->table('user')->sync('user_role', $relatedIds, 'user_id', 'role_id');

    protected function getCurrentRelatedIds($pivotTable, $foreignKey, $relatedKey, $relatedKeyValue) {
        $sql = "SELECT $relatedKey FROM $pivotTable WHERE $foreignKey = ?";
    
        $this->pdo->query($sql, [$relatedKeyValue]);
        $results = $this->pdo->fetchAll();
       
        return array_column($results, $relatedKey);
    }

    protected function updateExistingPivot($pivotTable, $foreignKey, $relatedKey, $foreignKeyValue, $relatedKeyValue, $attributes) {
     
        $set = [];
        foreach ($attributes as $column => $value) {
            $set[] = "$column = ?";
            $this->bindings[] = $value;
        }
        $sql = "UPDATE $pivotTable SET " . implode(', ', $set) . " WHERE $foreignKey = ? AND $relatedKey = ?";

        $bindings = array_merge($this->bindings, [$foreignKeyValue, $relatedKeyValue]);
        $this->pdo->query($sql, $bindings);
    }


    public function update(array $data) {

        $set = [];
        $conditionBindings = $this->bindings;
        $columnBindings = [];
        foreach ($data as $column => $value) {
            $set[] = "$column = ?";
            $columnBindings[] = $value;
        }
        
        $queryBindings = array_merge($columnBindings, $conditionBindings);
        
        $sql = "UPDATE $this->table SET " . implode(', ', $set);

        if ($this->conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $this->conditions);
        }
    
        $stmt = $this->pdo->query($sql, $queryBindings);
    
        return $stmt->rowCount();
    }

    public function delete() {

        
        $sql = "DELETE FROM $this->table";

        if ($this->conditions > 1) {
            $sql .= ' WHERE ' . implode($this->conditions);
        }else {
            $sql .= ' WHERE ' . implode(' AND ', $this->conditions);
        }
       
        $this->pdo->query($sql, $this->bindings);
        return $this->pdo->rowCount();
    }



    public function paginate($perPage= 10, $currentPage = 1) {
        $this->perPage = $perPage;
        $this->currentPage = $currentPage;

        // Calculate total records
        $countSql = "SELECT COUNT(*) as count FROM $this->table";

        if ($this->conditions) {
            $countSql .= ' WHERE ' . implode(' AND ', $this->conditions);
        }

        $this->pdo->query($countSql, $this->bindings);
        $result = $this->pdo->fetch();
      
        $this->totalRecords = $result['count'];

        // Calculate offset and limit
        $offset = ($currentPage - 1) * $perPage;
        $this->limit($perPage, $offset);

        $results = $this->get();
        $totalPages = ceil($this->totalRecords / $perPage);
       
        // Get paginated results
        // return $this->get();
             return [
            'data' => $results,
            'pagination' => [
                'total' => $this->totalRecords,
                'per_page' => $perPage,
                'current_page' => $currentPage,
                'total_pages' => $totalPages,
                'links' => $this->generatePaginationLinks($totalPages)
            ],
        ];
    }



    protected function generatePaginationLinks(int $totalPages) {
        $links = [];

        for ($page = 1; $page <= $totalPages; $page++) {
            $links[] = [
                'page' => $page,
                'url' => $this->generatePageUrl($page),
                'is_current' => $page == $this->currentPage
            ];
        }

        return $links;
    }

    protected function generatePageUrl(int $page) {
        $params = $_GET;
        $params['page'] = $page;
        return $_SERVER['PHP_SELF'] . '?' . http_build_query($params);
    }

    public function getPaginationLinks($baseUrl) {
        $totalPages = ceil($this->totalRecords / $this->perPage);
        $links = '';

        for ($i = 1; $i <= $totalPages; $i++) {
            $active = $i == $this->currentPage ? 'active' : '';
            $links .= "<a href=\"$baseUrl?page=$i\" class=\"$active\">$i</a> ";
        }

        return $links;

        // $paginationLinks = $queryBuilder->getPaginationLinks('/path/to/your/script.php');
    }

    public function statement(string $sql, array $bindings = [], $first = false) {
        $this->pdo->query($sql, $bindings);
        
        if($first){
           
            return $this->pdo->fetch();

        } else {

            return $this->pdo->fetchAll();
        }
    }

    public function raw(string $sql, array $bindings = [], ?int $perPage = null, int $currentPage = 1) {
        if ($perPage !== null) {
            // Calculate total records
            $countSql = "SELECT COUNT(*) as count FROM ($sql) as temp";
            $this->pdo->query($countSql, $bindings);
            $result = $this->pdo->fetch();
            $totalRecords = $result['count'];

            // Calculate total pages
            $totalPages = ceil($totalRecords / $perPage);

            // Calculate offset
            $offset = ($currentPage - 1) * $perPage;

            // Append limit and offset to SQL query
            $sql .= " LIMIT $perPage OFFSET $offset";
        }

        // Execute the raw SQL query
        $this->pdo->query($sql, $bindings);

        if ($perPage !== null) {
            $records = $this->pdo->fetchAll();
        
            return  [
                'data' => $records,
                'pagination' => [
                    'total' => $totalRecords,
                    'per_page' => $perPage,
                    'current_page' => $currentPage,
                    'total_pages' => $totalPages,
                    'links' => $this->generatePaginationLinks($totalPages)
                ],
            ];
        } else {
            return $this->pdo->fetchAll();
        }
    }
}