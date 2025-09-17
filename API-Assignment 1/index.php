<?php
// Getting data from RandomUser API
$url = "https://randomuser.me/api/?results=3"; // 3 user limit
$response = file_get_contents($url);

$data = json_decode($response, true);

// Saving user list
$users = $data["results"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Random Users</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Random User Profiles</h1>

    <?php foreach ($users as $u) { ?>
        <div class="user-box">
            <img src="<?php echo $u["picture"]["large"]; ?>" alt="user photo">
            <p><b>Name:</b> <?php echo $u["name"]["first"] . " " . $u["name"]["last"]; ?></p>
            <p><b>Email:</b> <?php echo $u["email"]; ?></p>
            <p><b>Country:</b> <?php echo $u["location"]["country"]; ?></p>
        </div>
    <?php } ?>

</body>
</html>
