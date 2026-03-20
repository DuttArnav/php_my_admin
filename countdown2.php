<?php
ob_implicit_flush(true);
ob_end_flush();
?>
<!DOCTYPE html>
<html>
<style>
    #countdown {
        font-size: 24px;
        font-weight: bolder;
        text-align: center;
        width: 200px;
        height: 50px;
        background-image: linear-gradient(45deg, red 0%, green 25%, blue 50%, yellow 75%);
        color: white;
    }
</style>
<body>
    <input type="text" id="countdown" value="5" readonly>
    <?php
    $number = 5;
    while ($number >= 1) {
        echo "<script>
            document.getElementById('countdown').value = '$number';
          </script>";
        flush();
        sleep(1);
        $number--;
    }
    echo "<script>
        document.getElementById('countdown').value = 'Exam Started!';
      </script>";
    ?>
</body>
</html>