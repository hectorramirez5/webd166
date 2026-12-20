<!-- I changed the file to PHP so that I can
 add my name using the $name variable -->
<?php // Chapter 13: Shared footer and administrator navigation. 
?>
</main>
<footer class="site-footer">
    <nav aria-label="Account navigation">
        <?php
        // TODO: Write an if/else using is_administrator().
        // Logged in: display Add Quote, View All Quotes, View Favorites, and Logout.
        // Logged out: display only a Login link.

        if (is_administrator()) {
            echo '<a href="add_quote.php">Add Quote</a>';
            echo '<a href="view_quotes.php">View ALL Quotes</a>';
            echo '<a href="view_favorites.php">View Favorites</a>';
            echo '<a href="logout.php">Logout</a>';
        } else {
            echo '<a href="login.php">Login</a>';
        }
        ?>
    </nav>
    <p>Content &copy; <?php echo $name ?> <?php date('Y') ?></p> <!-- TODO: Display $name and date('Y') here. -->
</footer>
</div>
</body>

</html>