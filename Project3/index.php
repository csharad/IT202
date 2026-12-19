<!DOCTYPE html>
<html>
<head>
    <title>Simple Chat</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script>
    function sendMessage() {
        var postData = $("#chatForm").serialize();
        $.post("update.php", postData, function(data) {
            document.getElementById("warning").innerHTML = data;
        });
    }

    function listen() {
        var name = document.getElementById("partner").value;
        if (name == "") {
            document.getElementById("reply").value = "";
        } 
        else {
            $.post("listen.php", {partner: name}, function(data) {
                document.getElementById("reply").value = data;
            });
        }
        setTimeout(listen, 1000);
    }
    </script>
    <style>
        body { font-family: Arial; background-color: #edf5f2; color: #21493e; }
        form { background-color: white; padding: 20px; width: 440px; margin: 20px auto; }
        input { font-size: 16px; padding: 6px; }
        textarea { font-size: 16px; padding: 6px; }
        td { background-color: #def0e7; padding: 6px; }
        #warning { color: #843816; }
    </style>
</head>
<body onload="listen()">
<form id="chatForm" method="post">
    <h1>Simple Chat</h1>
    <table>
        <tr><th>Chat users</th>
        <?php
        include("database.php");
        $result = mysqli_query($connect, "SELECT username FROM chat");
        while ($row = mysqli_fetch_assoc($result)) {echo "<td>" . $row["username"] . "</td>";}
        ?>
        </tr>
    </table>
    <p>Username<br><input type="text" name="username" id="username"></p>
    <p>Password<br><input type="password" name="password" id="password"></p>
    Your message: <br>
    <textarea name="message" id="message" rows="4" cols="40" onkeyup="sendMessage()"></textarea>
    <p id="warning">Your message updates as you type.</p>
    <hr>
    <p>Listen to<br><input type="text" id="partner"> <input type="button" value="Listen" onclick="listen()"></p>
    Their message: <br>
    <textarea id="reply" rows="4" cols="40" readonly></textarea>
</form>
</body>
</html>
