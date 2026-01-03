<html>
<head>
        <title>Budget</title>
        <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<?php    
    include 'cal.php';
 ?>   
    <div align = "center">
        <h1>Budget - 2026</h1>
        
        <div class="t1">
            <span class="t1Caption">2026 Budget for BIT</span>
            <table>
                <tr>
                    <td>W3 Campus Sem Fee</td>
                    <td><?= $W3C?> &times 2 Semester</td>
                </tr>

                <tr>
                    <td>Exam Fee</td>
                    <td><?= $ExamFee ?> &times 2 Semester</td>
                </tr>

                <tr>
                    <td>Year Renewal</td>
                    <td><?= $UCSCrenew ?></td>
                </tr>

                <tr class = "total">
                    <td>Total</td>
                    <td><?= ($W3C*2) + ($ExamFee*2) + $UCSCrenew ?></td>
                </tr>
            
            </table>
        </div>
<br>
        <div class = "t2">
            <span class = "t2Caption">Amount that needs to be reserved monthly</span>
            <table>
                <tr>
                    <td> </td>
                    <td>Yearly</td>
                    <td>Monthly</td>
                </tr>

                <tr>
                    <td>W3 Campus Sem Fee</td>
                    <td><?= $W3C?> &times 2</td>
                    <td><?= number_format((($W3C*2)/12),2)?></td>
                </tr>

                <tr>
                    <td>Exam Fee</td>
                    <td><?= $ExamFee?> &times 2</td>
                    <td><?=number_format((($ExamFee*2)/12),2)?></td>
                </tr>

                <tr>
                    <td>Year Renewal</td>
                    <td><?= $UCSCrenew?></td>
                    <td><?= number_format(($UCSCrenew/12),2)?></td>
                </tr>

                <tr></tr>

                <tr ><td colspan="3" class="separator"> </td></tr>

                <tr></tr>

                <tr>
                    <td>WiFi</td>
                    <td><?= $WiFi?> &times 12</td>
                    <td><?= $WiFi?></td>
                </tr>

                <tr>
                    <td>Feul</td>
                    <td><?= $Feul?> &times 12</td>
                    <td><?= $Feul?></td>
                </tr>

                <tr>
                    <td>Tools and Software</td>
                    <td><?= $Tools?></td>
                    <td><?= number_format(($Tools/12),2)?></td>
                </tr>
                
                <tr>
                    <td>Poket Money</td>
                    <td><?= $PocketMoney?> &times 12</td>
                    <td><?= $PocketMoney?></td>
                </tr>

                <tr>
                    <td>Total</td>
                    <td><?= (($W3C*2)+($ExamFee*2)+$UCSCrenew+($WiFi*12)+($Feul*12)+$Tools+($PocketMoney*12))?></td>
                    <td><?= number_format(((($W3C*2)+($ExamFee*2)+$UCSCrenew+($WiFi*12)+($Feul*12)+$Tools+($PocketMoney*12))/12),2)?></td>
                </tr>

            </table>
        </div>    

            <div>
                Weekly should earn Rs. <?=number_format((((($W3C*2)+($ExamFee*2)+$UCSCrenew+($WiFi*12)+($Feul*12)+$Tools+($PocketMoney*12))/12)/4),2);?> to just tokeep going.
            </div>
    </div>
    
</body>