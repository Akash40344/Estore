<?php include "header.php"; ?>

<div class="content">
    <h2>Register</h2>

    <form action="register_process.php" method="POST">

        <div>
            <label for="name">Full Name</label><br>
            <input type="text" name="name" id="name" required>
        </div><br>

        <?php
        if (isset($_GET['name_empty']) && !empty($_GET['name_empty'])) {
            echo '<span id="error">Please enter your full name</span><br><br>';
        }
        ?>

        <div>
            <label for="username">Username</label><br>
            <input type="text" name="username" id="username" required>
        </div><br>

        <div>
            <label for="phone">Phone</label><br>
            <input type="text" name="phone" id="phone" required>
        </div><br>

        <div>
            <label for="email">Email</label><br>
            <input type="email" name="email" id="email" required>
        </div><br>

        <div>
            <label for="password">Password</label><br>
            <input type="password" name="password" id="password" required>
        </div><br>

        <div>
            <label for="confirm_password">Confirm Password</label><br>
            <input type="password" name="confirm_password" id="confirm_password" required>
        </div><br>

        <div>
            <button type="submit" name="register">Register</button>
        </div>

    </form>
</div>

<?php include "footer.php"; ?>
