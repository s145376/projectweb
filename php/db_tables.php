<?php
/* =====================================================================
   db_tables.php  –  Shows every table of the database with all its records
   (SHOW TABLES + SELECT *). Used to check the data and for the
   screenshots of the report. Password hashes are shortened.
   Open one table only with:  db_tables.php?table=tasks
   ===================================================================== */
require 'db.php';
require 'layout.php';

// the names of all tables (SHOW TABLES)
$tables = [];
$result = $conn->query('SHOW TABLES');
while ($row = $result->fetch_row()) {
    $tables[] = $row[0];
}

// only one table? It must be a real table name (never put user text in SQL)
$only = field('table');
if ($only !== '' && in_array($only, $tables)) {
    $tables = [$only];
}

pageTop('Database tables', 'All tables of stm_db with their records.');
?>
    <p>
      <?php foreach ($tables as $t) { echo '<a class="btn btn-sm btn-outline-primary me-1 mb-1" href="db_tables.php?table=' . h($t) . '">' . h($t) . '</a>'; } ?>
      <a class="btn btn-sm btn-outline-secondary mb-1" href="db_tables.php">All tables</a>
    </p>
<?php
foreach ($tables as $table) {
    $rows = $conn->query('SELECT * FROM `' . $table . '`');
    $fields = $rows->fetch_fields();
    echo '<h2 class="h4 mt-4">' . h($table) . ' <span class="badge text-bg-secondary">' . $rows->num_rows . ' records</span></h2>';
    echo '<div class="table-responsive"><table class="table table-bordered table-striped table-sm small align-middle">';
    echo '<thead class="table-primary"><tr>';
    foreach ($fields as $f) {
        echo '<th scope="col">' . h($f->name) . '</th>';
    }
    echo '</tr></thead><tbody>';
    while ($row = $rows->fetch_assoc()) {
        echo '<tr>';
        foreach ($row as $name => $value) {
            if ($name === 'password_hash') {
                $value = substr($value, 0, 12) . '…';      // do not show the whole hash
            }
            echo '<td>' . ($value === null ? '<span class="text-muted">NULL</span>' : h($value)) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
pageBottom();
