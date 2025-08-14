<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
<h2>ORDER CAR</h2>
<hr>
     <?php 
        $Name_Car='';
        $Cost='';

        if(isset($car)) {
            $Name_Car=$car->Name_Car;
            $Cost=$car->Cost;
        }

        // $Car='';
        // $Color ='';
        // $Name_Order ='';
        // $Phone ='';
        // $Email ='';
        // $Country ='';
        // $Address ='';
        // $Date ='';
        // $Payment ='';
        // $Bank ='';
        // $Total_Cost ='';
       
        // if(isset($order)) {
        //     $Car=$order->Car;
        //     $Color=$order->Color;
        //     $Name_Order=$order->Name_Order;
        //     $Phone=$order->Phone;
        //     $Email=$order->Email;
        //     $Country=$order->Country;
        //     $Address=$order->Address;
        //     $Date=$order->Date;
        //     $Payment=$order->Payment;
        //     $Bank=$order->Bank;
        //     $Total_Cost=$order->Total_Cost;
        // }
    ?>
    
    <h3 style="color: #darkblue;">Option Car</h3>
    <form action="" method="post">
        <div class="wrapper">
        <label style="color:blue;">Car</label>
            <div class="input-data">
                <input type="text" name="Car" value="<?=$Name_Car?>" readonly>
            </div>
        </div>
        <div class="wrapper">
        <label style="color:blue;">Cost ($)</label>
            <div class="input-data">
                <input type="text" value="<?=$Cost?>" id="cash" readonly>
            </div>
        </div>
        <div class="wrapper">
            <label style="color: blue;">Colour</label>
            <select class="form-select" aria-label="Default select example" name="Color" required>>
                <option value="" selected>Open this select menu</option>
                <option value="black">black</option>
                <option value="white">white</option>
                <option value="red">red</option>
                <option value="green">green</option>
                <option value="blue">blue</option>
                <option value="yellow">yellow</option>
                <option value="orange">orange</option>
                <option value="purple">purple</option>
                <option value="pink">pink</option>
                <option value="brown">brown</option>
                <option value="gray">gray</option>
            </select>
        </div>
    <hr>
    <h3 style="color: darkblue;">Buyer Identity</h3>
    <div class="wrapper">
    <label style="color: blue;">User</label>
    <select class="form-select" aria-label="Default select example" id="select_nama" name="select_nama">
        <option value="">Choose User</option>
        <?php foreach ($databaseData as $data) : ?>
            <option value="<?php echo $data['Fullname']; ?>"><?php echo $data['Fullname']; ?></option>
        <?php endforeach; ?>
    </select>
    </div>

        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Name_Order" id="Name_Order" required>
                <div class="underline"></div>
                <label>Enter Name Order</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Phone" id="Phone" required>
                <div class="underline"></div>
                <label>Enter Phone</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="email" name="Email" id="Email" required>
                <div class="underline"></div>
                <label>Enter Email</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Country" id="Country" required>
                <div class="underline"></div>
                <label>Enter Country</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Address" id="Address" required>
                <div class="underline"></div>
                <label>Enter Address</label>
            </div>
        </div>
    <hr>
    <h3 style="color: #8b9626;">Payment Method</h3>
    <!-- pilih method -->
    <div class="wrapper">
    <label style="color: blue;">Method</label>
    <select class="form-select" aria-label="Default select example" name="payment" id="selectOption" onchange="showOptions()">
        <option value="">Choose Method</option>
        <option value="Debit">Debit</option>
        <option value="Credit">Credit</option>
        <option value="Cash">Cash</option>
    </select>
    </div>

    <div class="wrapper">
    <select class="form-select" aria-label="Default select example" id="optionA" style="display: none;" onchange="debit()">
        <option value="">Choose Bank</option>
        <option value="1">Visa</option>
        <option value="2">BRI</option>
        <option value="3">BCA</option>
        <option value="4">BNI</option>
        <option value="5">Mandiri</option>
    </select>

    <select class="form-select" aria-label="Default select example" name="unpaid" id="optionB" style="display: none;" onchange="credit()">
        <option value="">Choose Month</option>
        <option value="3">3x</option>
        <option value="6">6x</option>
        <option value="9">9x</option>
        <option value="12">12x</option>
    </select>

    <select class="form-select" aria-label="Default select example" id="optionC" style="display: none;" onchange="Cash()">
        <option value="">Choose</option>
        <option value="cash">Cash</option>
    </select>
    </div>

    <div class="wrapper" id="DPdisplay" style="display: none;">
        <label style="color:blue;">Down Payment (DP)</label>
            <div class="input-data">
                <input type="text" id="DP" name="DP" placeholder="input this first">
            </div>
    </div>

    <div class="wrapper">
        <label style="color:blue;">Cost Method ($)</label>
            <div class="input-data">
                <input type="text" id="CM" readonly>
            </div>
    </div>

    <div class="wrapper">
        <label style="color:blue;">Bank</label>
            <div class="input-data">
                <input type="text" name="bank" id="bank" readonly>
            </div>
    </div>

    <div class="wrapper">
        <label style="color:blue;">Total Cost ($)</label>
            <div class="input-data">
                <input type="text" name="total" id="total" readonly>
            </div>
    </div>
    <br>
    <div align="center">
        <button type="submit" class="btn btn-primary" name="submit" value="submit">PROCEED</button>
        <br><br><a onclick="history.back()" class="btn btn-danger" role="button">CANCEL</a>
    </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function showOptions() {
    var selectElement = document.getElementById("selectOption");
    var selectedValue = selectElement.value;
    var optionA = document.getElementById("optionA");
    var optionB = document.getElementById("optionB");
    var optionC = document.getElementById("optionC");
    var input = document.getElementById('DPdisplay');
    if (selectedValue === "Debit") {
        optionA.style.display = "block";
        optionB.style.display = "none";
        optionC.style.display = "none";
        input.style.display = "none";
    } else if (selectedValue === "Credit") {
        optionA.style.display = "none";
        optionB.style.display = "block";
        optionC.style.display = "none";
        input.style.display = "block";
    } else if (selectedValue === "Cash") {
        optionA.style.display = "none";
        optionB.style.display = "none";
        optionC.style.display = "block";
        input.style.display = "none";
    } else {
        optionA.style.display = "none";
        optionB.style.display = "none";
        optionC.style.display = "none";
        input.style.display = "none";
    }
}
function debit(){
    var x = document.getElementById("cash").value;
    var y = document.getElementById("optionA").value;
    if(y === ""){
            var z = parseInt(x) * 0;
            document.getElementById("CM").value = "";
            document.getElementById("bank").value = "";
            document.getElementById("total").value = "";
        }
    if(y === "1"){
            var z = parseInt(x) + 50;
            document.getElementById("CM").value = "50";
            document.getElementById("bank").value = "Visa";
            document.getElementById("total").value = z;
        }
    if(y === "2"){
            var z = parseInt(x) + 30;
            document.getElementById("CM").value = "30";
            document.getElementById("bank").value = "BRI";
            document.getElementById("total").value = z;
        }
    if(y === "3"){
            var z = parseInt(x) + 25;
            document.getElementById("CM").value = "25";
            document.getElementById("bank").value = "BCA";
            document.getElementById("total").value = z;
        }
    if(y === "4"){
            var z = parseInt(x) + 28;
            document.getElementById("CM").value = "28";
            document.getElementById("bank").value = "BNI";
            document.getElementById("total").value = z;
        }
    if(y === "5"){
            var z = parseInt(x) + 35;
            document.getElementById("CM").value = "35";
            document.getElementById("bank").value = "Mandiri";
            document.getElementById("total").value = z;
        }
}
function credit() {
    var x = document.getElementById("optionB").value;
    var y = document.getElementById("cash").value;
    var A = parseInt(DP.value);
    if(x === ""){
        document.getElementById("CM").value = "";
        document.getElementById("bank").value = "";
        document.getElementById("total").value = "";
        document.getElementById("DP").value = "";
    }
    if(x === "3"){
        var z = (y - A) / x;
        document.getElementById("CM").value = "3x/Month";
        document.getElementById("bank").value = "All Bank";
        document.getElementById("total").value = z;
    }
    if(x === "6"){
        var z = (y - A) / x;
        document.getElementById("CM").value = "6x/Month";
        document.getElementById("bank").value = "All Bank";
        document.getElementById("total").value = z;
    }
    if(x === "9"){
        var z = (y - A) / x;
        document.getElementById("CM").value = "9x/Month";
        document.getElementById("bank").value = "All Bank";
        document.getElementById("total").value = z;
    }
    if(x === "12"){
        var z = (y - A) / x;
        document.getElementById("CM").value = "12x/Month";
        document.getElementById("bank").value = "All Bank";
        document.getElementById("total").value = z;
    }
}
function Cash(){
    var x = document.getElementById("optionC").value;
    var y = document.getElementById("cash").value;
    if(x === ""){
        document.getElementById("CM").value = "";
        document.getElementById("bank").value = "";
        document.getElementById("total").value = "";
    }
    if(x === "cash"){
        var z = parseInt(y) + 10;
        document.getElementById("CM").value = "10";
        document.getElementById("bank").value = "Cash In Place";
        document.getElementById("total").value = z;
    }
}

// function populateForm() {
//     var selectedValue = document.getElementById('combobox').value;
//     var databaseData = <?php echo json_encode($databaseData); ?>;
//     var selectedData = databaseData.find(function(data) {
//         return data.id == parseInt(selectedValue);
//     });
//     document.getElementById('Name_Order').value = selectedData ? selectedData.value : '';
//     document.getElementById('Phone').value = selectedData ? selectedData.value : '';
// }

$(document).ready(function() {
            $('#select_nama').change(function() {
                var selectedOption = $(this).val();

                $.ajax({
                    url: '<?php echo site_url('order/get_data_by_name'); ?>',
                    type: 'POST',
                    data: { selectedOption: selectedOption },
                    dataType: 'json',
                    success: function(response) {
                        $('#Name_Order').val(response.Fullname);
                        $('#Phone').val(response.Phone);
                        $('#Email').val(response.Email);
                        $('#Country').val(response.Country);
                        $('#Address').val(response.Address);
                    }
                });
            });
            $('#select_nama').trigger('change');
});
</script>

</div>
</div>
</body>
</html>