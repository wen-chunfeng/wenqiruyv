<?php
session_start();


    if (!isset($_SESSION['judges']) || !isset($_SESSION['players'])) {
        die("请先设置评委和选手！<a href='setup.php'>去设置</a>");
    }


    if (!isset($_SESSION['scores'])) {
        $_SESSION['scores'] = [];
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_scores'])) {
        $judge_index = $_POST['judge_index'];


        foreach ($_SESSION['players'] as $p_index => $player) {
            $score_key = 'score_' . $p_index;
            if (isset($_POST[$score_key]) && $_POST[$score_key] !== '') {
                $score = floatval($_POST[$score_key]);
                if ($score >= 0 && $score <= 10) {
                    $_SESSION['scores'][$judge_index][$p_index] = $score;
                }
            }
        }

        echo "评分保存成功！<br><br>";
    }


    if (isset($_GET['action']) && $_GET['action'] == 'reset') {
        $_SESSION['scores'] = [];
        echo "评分已重置！<br><br>";
    }

    $judges = $_SESSION['judges'];
    $players = $_SESSION['players'];
    function calculateAverage($scores, $player_index, $judges) {
        $player_scores = [];

        foreach ($judges as $j_index => $judge) {
            if (isset($scores[$j_index][$player_index])) {
                $player_scores[] = $scores[$j_index][$player_index];
            }
        }

        sort($player_scores);
        array_shift($player_scores);
        array_pop($player_scores);
        $average = array_sum($player_scores) / count($player_scores);

    return [
            'average' => $average,
            'scores' => $player_scores
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>评分系统</title>
    <link rel="stylesheet" href="menuback.css">
</head>

<body>

<h1>评分系统 (去掉最高分和最低分)</h1>

<!-- 评委选择 -->
<h3>选择评委</h3>
<form method="POST">
    <select name="judge_index" required>
        <option value="">请选择评委</option>
        <?php foreach ($judges as $index => $judge): ?>
            <option value="<?= $index ?>"><?= htmlspecialchars($judge) ?></option>
        <?php endforeach; ?>
    </select>

    <h3>为选手评分 (0-10分)</h3>
    <table border="1">
        <tr>
            <th>选手</th>
            <th>评分</th>
        </tr>
        <?php foreach ($players as $p_index => $player): ?>
            <tr>
                <td><?= htmlspecialchars($player) ?></td>
                <td>
                    <input type="number"
                           name="score_<?= $p_index ?>"
                           min="0" max="10" step="0.1">
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <input type="submit" name="submit_scores" value="提交评分">
    <input type="reset" value="清空输入">
</form>

<hr>

<!-- 查看详细评分 -->
<h3>评分记录</h3>
<table border="1">
    <tr>
        <th>选手</th>
        <?php foreach ($judges as $judge): ?>
            <th><?= htmlspecialchars($judge) ?></th>
        <?php endforeach; ?>
        <th>平均分</th>
    </tr>

    <?php foreach ($players as $p_index => $player): ?>
        <?php
        $result = calculateAverage($_SESSION['scores'], $p_index, $judges);
        $average = $result['average'];
        ?>
        <tr>
            <td><?= htmlspecialchars($player) ?></td>
            <?php foreach ($judges as $j_index => $judge): ?>
                <?php
                $score = isset($_SESSION['scores'][$j_index][$p_index])
                        ? $_SESSION['scores'][$j_index][$p_index]
                        : '-';
                ?>
                <td><?= $score ?></td>
            <?php endforeach; ?>
            <td><?= number_format($average, 2) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="shezhi.html">重新设置评委/选手</a> |
<a href="looksystem.php">查询保存</a>
</body>
</html>