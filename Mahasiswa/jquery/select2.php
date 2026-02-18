<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Include Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <!-- Include jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include Select2 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }

        .container {
            width: 300px;
            margin: 0 auto;
        }

        select {
            width: 100%;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Select2 Dropdown Example</h2>
    
    <!-- Select Dropdown -->
    <select id="mySelect2" class="select2" style="width: 100%">
        <option value="apple">Apple</option>
        <option value="banana">Banana</option>
        <option value="cherry">Cherry</option>
        <option value="date">Date</option>
        <option value="elderberry">Elderberry</option>
        <option value="fig">Fig</option>
        <option value="grape">Grape</option>
        <option value="honeydew">Honeydew</option>
    </select>

    <button id="getValueButton">Get Selected Value</button>

    <p id="selectedValue">Selected value will appear here...</p>
</div>

<script>
    // Initialize Select2 on the select element
    $(document).ready(function() {
        $('#mySelect2').select2();  // Initialize Select2 for the select element

        // Handle button click to get the selected value
        $('#getValueButton').click(function() {
            var selectedValue = $('#mySelect2').val(); // Get selected value
            $('#selectedValue').text('You selected: ' + selectedValue); // Display the selected value
        });
    });
</script>

</body>
</html>
