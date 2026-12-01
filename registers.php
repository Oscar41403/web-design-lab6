<?php
$page_title = 'Apply for membership';[cite: 19]
include 'includes/header.php';[cite: 18]
?>
<main>
    <h2>Membership Application Form</h2>
    <form action="process-register.php" method="post">[cite: 21]
        <label for="first-nam">First Name:</label>
        <input type="text" id="first-name" name="first_name" required>

        <label for="last-name">Last Name:</label>
        <input type="text" id="last-name" name="last_name" required>

        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" required>

        <label for="route">Select Route:</label>
        <select id="route" name="route">
            <option value="1">Kiserian</option>[cite: 17]
            <option value="2">Ngong</option>[cite: 17]
            <option value="3">Rongai</option>[cite: 17]
        </select>

        <button type="submit">Apply to join</button>
    </form>
</main>
<?php include 'includes/footer.php'; ?>[cite: 20]