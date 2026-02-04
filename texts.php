<?php
    session_start();


    if (isset($_POST['judges'])) {
        $judges_text = $_POST['judges'];
        $judges_list = explode("\n", $judges_text);

        $clean_judges = [];
        foreach ($judges_list as $judge) {
            $judge = trim($judge);
            if (!empty($judge)) {
                $clean_judges[] = $judge;
            }
        }

        $_SESSION['judges'] = $clean_judges;
        echo "<p>评委设置成功！共 " . count($clean_judges) . " 位评委。</p>";
    }

    if (isset($_POST['players'])) {

        $players_text = $_POST['players'];
        $players_list = explode("\n", $players_text);

        $clean_players = [];
        foreach ($players_list as $player) {
            $player = trim($player);
            if (!empty($player)) {
                $clean_players[] = $player;
            }
        }

        $_SESSION['players'] = $clean_players;
        echo "<p>选手设置成功！共 " . count($clean_players) . " 位选手。</p>";
    }
    echo '<a href="shezhi.html">返回</a>';

?>
