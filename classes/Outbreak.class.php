<?php 

class Outbreak {
    // this is if there is any outbreak
    public static function add($token, $outbreakDisease, $comments, $location, $measures) {
        if ($token == "") {
            $time = time(); 
            $token = md5(uniqid() . time() . unixtojd()); 
            Db::insert(
                "outbreaks",
                array("outBreak", "comments", "location", "cTime", "measures", "token"), 
                array($outbreakDisease, $comments, $location, $time, $measures, $token)
            );
            
            Messages::success("Outbreak has been added. Doctors will be able to see it and take necessary measures.");
        } else {
            self::edit($token, $outbreakDisease, $comments, $location, $measures);
            Messages::success("Outbreak has been edited. <strong><a href='outbreaks.php'>View edited record</a></strong>");
        }
    }

    public static function load() {
        // ✅ Fixed: Changed 'Database' to 'Db'
        $query = Db::fetch("outbreaks", "*", "", "", "id DESC", "", "");
        
        if (Db::count($query) > 0) {
            echo "<div class='table-responsive'>";
            echo "<table class='table table-hover table-bordered'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>" . t('outbreak') . "</th>";
            echo "<th>" . t('comments') . "</th>";
            echo "<th>" . t('location') . "</th>";
            echo "<th>" . t('recorded') . "</th>";
            echo "<th>" . t('measures') . "</th>";
            echo "<th>" . t('action') . "</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
            
            while ($row = Db::assoc($query)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['outBreak']) . "</td>";
                echo "<td>" . htmlspecialchars($row['comments']) . "</td>";
                echo "<td>" . htmlspecialchars($row['location']) . "</td>";
                echo "<td>" . date('Y-m-d H:i:s', $row['cTime']) . "</td>"; // assuming cTime is timestamp
                echo "<td>" . htmlspecialchars($row['measures']) . "</td>";
                echo "<td><a href='add-outbreaks.php?token=" . urlencode($row['token']) . "'>" . t('edit') . "</a></td>";
                echo "</tr>";
            }
            
            echo "</tbody>";
            echo "</table>";
            echo "</div>";
        } else {
            echo "<p>" . t('no_records_moment') . "</p>";
        }
    }

    public static function delete($token) {
        Db::delete("outbreaks", "token = ?", $token); 
    }

    public static function get($token, $field) {
        $query = Db::fetch("outbreaks", $field, "token = ?", $token, "id DESC", "", "");
        $data = Db::num($query); 
        return $data[0] ?? null;
    }

    public static function edit($token, $outbreakDisease, $comments, $location, $measures) {
        Db::update(
            "outbreaks", 
            array("outBreak", "comments", "location", "measures"), 
            array($outbreakDisease, $comments, $location, $measures),
            "token = ?", $token
        );
    }
}