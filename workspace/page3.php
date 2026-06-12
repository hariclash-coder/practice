<html>


<style>
    input {
        padding: 10px;

    }
</style>

<body style="background-color: antiquewhite;">
<?php
    <center>
        <h1>
            STOCK UPDATING PAGE
        </h1><br><br>
        <form action="kl.php" method="post">
            ITEM_NO:
            <input type="text" name="itemno" style="margin-left: 25px; "><br><br>
            ITEM_NAME:
            <input type="text" name="itemname" style="margin-left: 5px;"><br><br>
            PRICE:
            <input type="text" name="itemprice" style="margin-left: 36px;"><br><br>
            CURRENT_STOCK:
            <input type="text" name="stock"><br><br>
            <button type="submit"> ENTER THE STOCK</button>



        </form>
        <a href="page1.html"> <button style="background-color: rgb(24, 31, 160); border-radius: 25px;">
                BACK
            </button></a>



    </center>
    ?>


</body>

</html>