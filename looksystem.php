<?php
session_start();

$players = $_SESSION['players'];
$judges = $_SESSION['judges'] ?? [];
$scores = $_SESSION['scores'] ?? [];

$results = [];
foreach ($players as $p_index => $player) {
    $total = 0;
    $count = 0;
    $max = 0;
    $min = 10;

    foreach ($judges as $j_index => $judge) {
        if (isset($scores[$j_index][$p_index])) {
            $score = $scores[$j_index][$p_index];
            $total += $score;
            $count++;

            if ($score > $max) $max = $score;
            if ($score < $min) $min = $score;
        }
    }

    $average = $count > 0 ? $total / $count : 0;
    $results[] = [
            'name' => $player,
            'average' => $average,
            'count' => $count,
            'max' => $max,
            'min' => $min,
            'total' => $total
    ];
}


usort($results, function($a, $b) {
    return $b['average'] <=> $a['average'];
});

$rank = 1;
foreach ($results as &$result) {
    $result['rank'] = $rank++;
    $result['average_fmt'] = number_format($result['average'], 2);
}

if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=成绩排名_' . date('Ymd_His') . '.csv');

    echo "排名,选手姓名,平均分,评委人数\n";
    foreach ($results as $result) {
        echo $result['rank'] . ','
                . $result['name'] . ','
                . $result['average_fmt'] . ','
                . $result['count'] . "\n";
    }
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>查询导出</title>
    <link rel="stylesheet" href="cha.css">
</head>
<body>
    <div class="container">
        <h1>成绩排名</h1>

        <a href="?export=csv" class="export-btn">导出CSV文件</a>

        <table>
            <thead>
            <tr>
                <th>排名</th>
                <th>选手姓名</th>
                <th>平均分</th>
                <th>评委人数</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($results as $result): ?>
                <tr>
                    <td>
                        <?php
                        echo $result['rank'];
                        ?>
                    </td>
                    <td><?= htmlspecialchars($result['name']) ?></td>
                    <td><strong><?= $result['average_fmt'] ?></strong></td>
                    <td><?= $result['count'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 30px;">
            <a href="textsystem.php">返回评分页面</a> |
            <a href="shezhi.html">重新设置评委选手</a>
        </div>
    </div>



</body>
</html>