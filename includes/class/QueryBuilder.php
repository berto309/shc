<?php
class QueryBuilder
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
        return $this->pdo->lastInsertId();
    }

    public function select($table, $columns = ['*'])
    {
        $columns = implode(', ', $columns);
        $sql = "SELECT $columns FROM $table";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function where($table, $column, $operator, $value)
    {
        $sql = "SELECT * FROM $table WHERE $column $operator ? LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$value]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(string $table, array $data, array $conditions)
    {
        $set = '';
        foreach ($data as $key => $value) {
            $set .= "$key = :$key, ";
        }
        $set = rtrim($set, ', ');
        $where = $this->buildWhereClause($conditions);
        $sql = "UPDATE $table SET $set $where";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_merge($data, $conditions));
        return $stmt->rowCount();
    }

    public function delete($table, $conditions)
    {
        $where = $this->buildWhereClause($conditions);
        $sql = "DELETE FROM $table $where";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($conditions);
        return $stmt->rowCount();
    }

    public function join($table1, $table2, $column1, $column2)
    {
        $sql = "SELECT * FROM $table1 INNER JOIN $table2 ON $table1.$column1 = $table2.$column2";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function subquery($table, $column, $subqueryTable, $subqueryColumn, $condition)
    {
        $sql = "SELECT * FROM $table WHERE $column IN (SELECT $subqueryColumn FROM $subqueryTable WHERE $condition)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function with($table1, $table2, $column1, $column2)
    {
        $sql = "SELECT * FROM $table1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($results as &$result) {
            $relatedData = $this->where($table2, $column2, '=', $result[$column1]);
            $result[$table2] = $relatedData;
        }

        return $results;
    }

    public function whereIn($table, $column, $ids)
    {
        $ids = implode(',', $ids);
        $sql = "SELECT * FROM $table WHERE $column IN ($ids)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function buildWhereClause($conditions)
    {
        $where = '';
        foreach ($conditions as $key => $value) {
            $where .= " AND $key = :$key";
        }
        return 'WHERE ' . ltrim($where, ' AND');
    }

    public function paginate($table, $perPage = 10, $currentPage = 1)
{
    $offset = ($currentPage - 1) * $perPage;
    $sql = "SELECT * FROM $table ORDER BY id DESC LIMIT $perPage OFFSET $offset";
    $stmt = $this->pdo->query($sql);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalStmt = $this->pdo->query("SELECT COUNT(*) FROM $table");
    $totalRecords = $totalStmt->fetchColumn();
    $totalPages = ceil($totalRecords / $perPage);

    return [
        'records' => $records,
        'totalPages' => $totalPages,
        'currentPage' => $currentPage,
    ];
}
}

// Example usage:
// $pdo = new PDO('mysql:host=localhost;dbname=test', 'username', 'password');
// $queryBuilder = new QueryBuilder($pdo);

// Eager loading relationship
// $usersWithPosts = $queryBuilder->with('users', 'posts', 'id', 'user_id');
// print_r($usersWithPosts);



// Initialize QueryBuilder
// $queryBuilder = new QueryBuilder($db);

// Fetch current page from the query string, default is 1
// $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Paginate the results
// $paginationData = $queryBuilder->table('users')
//     ->select('id', 'name', 'email')
//     ->where('active', '=', 1)
//     ->paginate(10, $currentPage);

// Extract data from paginationData
// $records = $paginationData['records'];
// $totalPages = $paginationData['totalPages'];
// $currentPage = $paginationData['currentPage'];

// Display the results in an HTML table
// echo '<table>';
// echo '<tr><th>ID</th><th>Name</th><th>Email</th></tr>';
// foreach ($records as $row) {
//     echo '<tr>';
//     echo '<td>' . htmlspecialchars($row['id']) . '</td>';
//     echo '<td>' . htmlspecialchars($row['name']) . '</td>';
//     echo '<td>' . htmlspecialchars($row['email']) . '</td>';
//     echo '</tr>';
// }
// echo '</table>';

// Display pagination links
// echo '<div class="pagination">';
// for ($i = 1; $i <= $totalPages; $i++) {
//     $active = $i == $currentPage ? 'active' : '';
//     echo "<a href=\"?page=$i\" class=\"$active\">$i</a> ";
// }
// echo '</div>';
?>
