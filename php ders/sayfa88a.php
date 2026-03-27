<form method="post" action="">
    DOĞUM YILI:
    <select name="yil">
        <?php
        for ($i = date("Y") - 18; $i >= date("Y") - 120; $i--) {
            echo "<option value=\"$i\">$i</option>";
        }
        ?>
    </select>
</form>