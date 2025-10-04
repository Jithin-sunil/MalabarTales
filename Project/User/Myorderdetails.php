<?php

session_start();
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css"
            />
        <style>
            .food-image {
                float: left;
                width: 15%;
            }

            .food-details {
                float: left;
                width: 20%;
            }

            .food-price {
                float: left;
                width: 12%;
            }

            .food-quantity {
                float: left;
                width: 16%;
            }

            .food-removal {
                float: left;
                width: 9%;
            }

            .food-line-price {
                float: left;
                width: 12%;
                text-align: right;
            }

            /* This is used as the traditional .clearfix class */
            .group:before,
            .vendorping-orderdetails:before,
            .column-labels:before,
            .food:before,
            .totals-item:before,
            .group:after,
            .vendorping-orderdetails:after,
            .column-labels:after,
            .food:after,
            .totals-item:after {
                content: "";
                display: table;
            }

            .group:after,
            .vendorping-orderdetails:after,
            .column-labels:after,
            .food:after,
            .totals-item:after {
                clear: both;
            }

            .group,
            .vendorping-orderdetails,
            .column-labels,
            .food,
            .totals-item {
                zoom: 1;
            }

            /* Apply clearfix in a few localplaces */
            /* Apply dollar signs */
            .food .food-price:before,
            .food .food-line-price:before,
            .totals-value:before {
                content: "₹";
            }

            /* Body/Header stuff */
            body {
                padding: 0px 30px 30px 20px;
                font-family: "HelveticaNeue-Light", "Helvetica Neue Light",
                    "Helvetica Neue", Helvetica, Arial, sans-serif;
                font-weight: 100;
            }

            h1 {
                font-weight: 100;
            }

            label {
                color: #aaa;
            }

            .vendorping-orderdetails {
                margin-top: -45px;
            }

            /* Column headers */
            .column-labels label {
                padding-bottom: 15px;
                margin-bottom: 15px;
                border-bottom: 1px solid #eee;
            }
            .column-labels .food-image,
            .column-labels .food-details,
            .column-labels .food-removal {
                text-indent: -9999px;
            }

            /* food entries */
            .food {
                margin-bottom: 20px;
                padding-bottom: 10px;
                border-bottom: 1px solid #eee;
            }
            .food .food-image {
                text-align: center;
            }
            .food .food-image img {
                width: 100px;
            }
            .food .food-details .food-title {
                margin-right: 20px;
                font-family: "HelveticaNeue-Medium", "Helvetica Neue Medium";
            }
            .food .food-details .food-description {
                margin: 5px 20px 5px 0;
                line-height: 1.4em;
            }
            .food .food-quantity input {
                width: 40px;
            }
            .food .remove-food {
                border: 0;
                padding: 4px 8px;
                background-color: #c66;
                color: #fff;
                font-family: "HelveticaNeue-Medium", "Helvetica Neue Medium";
                font-size: 12px;
                border-radius: 3px;
            }
            .food .remove-food:hover {
                background-color: #a44;
            }

            /* Totals section */
            .totals .totals-item {
                float: right;
                clear: both;
                width: 100%;
                margin-bottom: 10px;
            }
            .totals .totals-item label {
                float: left;
                clear: both;
                width: 79%;
                text-align: right;
            }
            .totals .totals-item .totals-value {
                float: right;
                width: 21%;
                text-align: right;
            }
            .totals .totals-item-total {
                font-family: "HelveticaNeue-Medium", "Helvetica Neue Medium";
            }

            .checkout {
                float: right;
                border: 0;
                margin-top: 20px;
                padding: 6px 25px;
                background-color: #6b6;
                color: #fff;
                font-size: 25px;
                border-radius: 3px;
            }

            .checkout:hover {
                background-color: #494;
            }

            /* Make adjustments for tablet */
            @media screen and (max-width: 650px) {
                .vendorping-orderdetails {
                    margin: 0;
                    padding-top: 20px;
                    border-top: 0px solid #eee;
                }

                .column-labels {
                    display: none;
                }

                .food-image {
                    float: right;
                    width: auto;
                }
                .food-image img {
                    margin: 0 0 10px 10px;
                }

                .food-details {
                    float: none;
                    margin-bottom: 10px;
                    width: auto;
                }

                .food-price {
                    clear: both;
                    width: 70px;
                }

                .food-quantity {
                    width: 100px;
                }
                .food-quantity input {
                    margin-left: 20px;
                }

                .food-quantity:before {
                    content: "x";
                }

                .food-removal {
                    width: auto;
                }

                .food-line-price {
                    float: left	;
                    width: 70px;
                }
            }
            /* Make more adjustments for phone */
            @media screen and (max-width: 350px) {
                .food-removal {
                    float: right;
                }

                .food-line-price {
                    float: right;
                    clear: left;
                    width: auto;
                    margin-top: 10px;
                }

                .food .food-line-price:before {
                    content: "Item Total: ₹";
                }

                .totals .totals-item label {
                    width: 60%;
                }
                .totals .totals-item .totals-value {
                    width: 40%;
                }
            }


            label{
                margin: 0px 15px;
            }



            /*SWITCH 2 ------------------------------------------------*/
            .switch2{
                position: relative;
                display: inline-block;
                width: 60px;
                height: 32px;
                border-radius: 27px;
                background-color: #bdc3c7;
                cursor: pointer;
                transition: all .3s;
            }
            .switch2 input{
                display: none;
            }
            .switch2 input:checked + div{
                left: calc(100% - 40px);
            }
            .switch2 div{
                position: absolute;
                width: 40px;
                height: 40px;
                border-radius: 25px;
                background-color: white;
                top: -4px;
                left: 0px;
                box-shadow: 0px 0px 0.5px 0.5px rgb(170,170,170);
                transition: all .2s;
            }

            .switch2-checked{
                background-color: #2ecc71;
            }


        </style>
    </head>
    <?php
       
        if (isset($_POST["btn_checkout"])) {
                 
                 $amt = $_POST["orderdetailstotalamt"];
                
                
                $selC = "select * from tbl_orderhead where user_id='" .$_SESSION["uid"]. "'and orderhead_status='0'";
                $rs = $Con->query($selC);
                $row=$rs->fetch_assoc();
                 $_SESSION["bid"] = $row["orderhead_id"];
                
                $upQry1 = "update tbl_orderhead set orderhead_date=curdate(),orderhead_amount='".$amt."',orderhead_status='1' where user_id='" .$_SESSION["uid"]. "' and orderhead_status=0";
				$Con->query($upQry1);
				
				 $upQry1 = "update tbl_orderdetails set orderdetails_status='1' where orderhead_id='" .$row["orderhead_id"]. "'";
                if($Con->query($upQry1))
                {
					
					
					if(isset($_POST["cb_checkout"]))
					{
						?>
                    <script>
					window.location="Payment.php";
					</script>
                    <?php
					}
					else
					{
						?>
							<script>
                            window.location="Myorderhead.php";
                            </script>
                            <?php
					}
					
                   
         		  	
					
                }
                 
                
                
   
        }


    ?>
    <body onload="recalculateorderdetails()" style="padding:0px">
    
    <br><br><br><br><br>
    <div style="padding: 30px;" align="center">
        <h1>Orders</h1>
        <br>
        <br>
            <div class="column-labels">
                <label class="food-price" style="width: 13%; text-align:center">Image</label>
                <label class="food-price" style="width: 16%; text-align:center">Details</label>	
                <label class="food-price" style="width: 10%; text-align:center">Price</label>
                <label class="food-price" style="width: 13%; text-align:center">Qty</label>
                <label class="food-price" style="width: 10%; text-align:center">Remove</label>
                <label class="food-price" style="width: 16%; text-align:center">Total</label>
            </div>
<form method="post">
        <div class="vendorping-orderdetails" style="margin-top: 50px">            <?php                
            $sel = "select * from tbl_orderhead b inner join tbl_orderdetails c on c.orderhead_id=b.orderhead_id where b.user_id='" .$_SESSION["uid"]. "' and orderhead_status='0' and orderdetails_status=0";
            $res = $Con->query($sel);
                while ($row=$res->fetch_assoc()) {
                    $selPr = "select * from tbl_food where food_id='" .$row["food_id"]. "'";
                    $respr = $Con->query($selPr);
                    if ($rowpr=$respr->fetch_assoc()) {
                        $selstock = "select sum(stock_qty) as stock from tbl_stock where food_id='".$rowpr["food_id"]."'";
						$selstock1="select sum(orderdetails_qty) as quantity from tbl_orderdetails where food_id='".$rowpr["food_id"]."' and orderdetails_status >'0'";
						$chk=$Con->query($selstock1)->fetch_assoc();
                        $resst = $Con->query($selstock);
                    if ($rowst=$resst->fetch_assoc()) {
            ?>

            <div class="food">
                <div class="food-image">
                    <img
                        src="../Assets/Files/food/Gallery/<?php echo $rowpr["food_photo"] ?>"
                        />
                </div>
                <div class="food-details">
                    <div class="food-title"><?php echo $rowpr["food_name"] ?></div>
                    <p class="food-description">
                    <?php echo $rowpr["food_description"] ?>
                    </p>
                </div>
                <div class="food-price "	><?php echo $rowpr["food_price"] ?></div>
                <div class="food-quantity">
                <select id="<?php echo $row["orderdetails_id"]?>" style="width:90px">
                	<?php
					for ($k=1;$k<=($rowst["stock"]-$chk["quantity"]);$k++)
					{
						?>
                        <option <?php if($row["orderdetails_qty"]==$k){ echo "selected";} ?> value="<?php echo $k ?>"><?php echo $k ?></option>
						<?php
					}
					?>
                </select>
                </div>
                <div class="food-removal">
                    <button class="remove-food" value="<?php echo $row["orderdetails_id"] ?>">Remove</button>
                </div>
                <div class="food-line-price">
                    <?php
                        $pr = $rowpr["food_price"];
                        $qty = $row["orderdetails_qty"];
                        $tot = (int)$pr * (int)$qty;
                        echo $tot;
                    ?>
                </div>
            </div>
            <?php
                    }
                }
              
                }
            ?>

            <div class="totals">
                <div class="totals-item totals-item-total">
                    <label>Grand Total</label>
                    <div class="totals-value" id="orderdetails-total">0</div>
                    <input type="hidden" id="orderdetails-totalamt" name="orderdetailstotalamt" value=""/>
                </div>
            </div>
            
            
             	<span >COD</span>
                <label class="switch2 switch2-checked">
                    <input type="checkbox" name="cb_checkout" checked />
                    <div></div>
                </label>
                <span>Card Payment</span>
                
                
                
                <button type="submit" class="checkout" name="btn_checkout">Checkout</button>
            

        </div>
</form>
        <!-- partial -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
        <script>
        /* Set rates + misc */
        var fadeTime = 300;

        /* Assign actions */
        $(".food-quantity select").change(function() {
			
			$.ajax({
                url: "../Assets/AjaxPages/AjaxCart.php?action=Update&id=" + this.id + "&qty=" + this.value
            });
            updateQuantity(this);

        });

        $(".food-removal button").click(function() {

            $.ajax({
                url: "../Assets/AjaxPages/AjaxCart.php?action=Delete&id=" + this.value
            });
            removeItem(this);
        });

        /* Recalculate orderdetails */
        function recalculateorderdetails() {
            var subtotal = 0;

            /* Sum up row totals */
            $(".food").each(function() {
                subtotal += parseFloat(
                        $(this).children(".food-line-price").text()
                        );
            });

            /* Calculate totals */
            var total = subtotal;

            /* Update totals display */
            $(".totals-value").fadeOut(fadeTime, function() {
                $("#orderdetails-total").html(total.toFixed(2));
                document.getElementById("orderdetails-totalamt").value = total.toFixed(2);
                if (total == 0) {
                    $(".checkout").fadeOut(fadeTime);
                } else {
                    $(".checkout").fadeIn(fadeTime);
                }
                $(".totals-value").fadeIn(fadeTime);
            });
        }

        /* Update quantity */
        function updateQuantity(quantityInput) {
            /* Calculate line price */
            var foodRow = $(quantityInput).parent().parent();
            var price = parseFloat(foodRow.children(".food-price").text());
            var quantity = $(quantityInput).val();
            var linePrice = price * quantity;
            /* Update line price display and recalc orderdetails totals */
            foodRow.children(".food-line-price").each(function() {
                $(this).fadeOut(fadeTime, function() {
                    $(this).text(linePrice.toFixed(2));
                    recalculateorderdetails();
                    $(this).fadeIn(fadeTime);
                });
            });
        }

        /* Remove item from orderdetails */
        function removeItem(removeButton) {
            /* Remove row from DOM and recalc orderdetails total */
            var foodRow = $(removeButton).parent().parent();
            foodRow.slideUp(fadeTime, function() {
                foodRow.remove();
                recalculateorderdetails();
            });

        }

        $('.switch2 input').on('change', function() {
            var dad = $(this).parent();
            if ($(this).is(':checked'))
                dad.addClass('switch2-checked');
            else
                dad.removeClass('switch2-checked');
        });
        </script>
    </div>
    </body>
    
</html>