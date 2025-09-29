<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Children Info Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: #f9f9f9;
    }
    form {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      width: 500px;
      max-height: 90vh; /* prevent form from overflowing screen */
      display: flex;
      flex-direction: column;
    }
    h2 {
      text-align: center;
      margin-bottom: 15px;
    }
    #childrenFields {
      flex: 1;
      overflow-y: auto; /* enable scroll */
      max-height: 60vh; /* adjust scroll height */
      padding-right: 5px;
    }
    .child-block {
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 15px;
      margin-bottom: 15px;
      background: #fafafa;
    }
    label {
      display: block;
      font-weight: bold;
      margin-top: 8px;
      text-align: left;
    }
    input {
      width: 95%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .buttons {
      text-align: center;
      margin-top: 10px;
    }
    button {
      padding: 8px 16px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      margin: 5px;
      font-size: 14px;
    }
    .add-btn {
      background: #007bff;
      color: white;
    }
    .add-btn:hover {
      background: #0056b3;
    }
    .remove-btn {
      background: #dc3545;
      color: white;
    }
    .remove-btn:hover {
      background: #a71d2a;
    }
    .submit-btn {
      background: #008000;
      color: white;
      font-size: 16px;
    }
    .submit-btn:hover {
      background: #006400;
    }
  </style>
</head>
<body>
  <form action="submit.php" method="POST" id="childrenForm">
    <h2>Children Information</h2>
    <div id="childrenFields">
      <div class="child-block">
        <label>Child's Name:</label>
        <input type="text" name="children[0][name]" placeholder="Enter child's name" required>

        <label>Birthday:</label>
        <input type="date" name="children[0][birthday]" required>

        <label>Age:</label>
        <input type="number" name="children[0][age]" placeholder="Enter age" required>

        <label>Occupation:</label>
        <input type="text" name="children[0][occupation]" placeholder="Enter occupation">
      </div>
    </div>

    <div class="buttons">
      <button type="button" class="add-btn" onclick="addChild()">➕ Add Another Child</button>
      <button type="submit" class="submit-btn">Submit</button>
    </div>
  </form>

  <script>
    let childIndex = 1; // start from 1 since 0 is already in form

    function addChild() {
      let div = document.createElement("div");
      div.classList.add("child-block");
      div.innerHTML = `
        <label>Child's Name:</label>
        <input type="text" name="children[${childIndex}][name]" placeholder="Enter child's name" required>

        <label>Birthday:</label>
        <input type="date" name="children[${childIndex}][birthday]" required>

        <label>Age:</label>
        <input type="number" name="children[${childIndex}][age]" placeholder="Enter age" required>

        <label>Occupation:</label>
        <input type="text" name="children[${childIndex}][occupation]" placeholder="Enter occupation">

        <button type="button" class="remove-btn" onclick="removeChild(this)">❌ Remove</button>
      `;
      document.getElementById("childrenFields").appendChild(div);
      childIndex++;
    }

    function removeChild(button) {
      button.parentElement.remove();
    }
  </script>
</body>
</html>
