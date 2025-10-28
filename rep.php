<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CTtaste Receipt</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Courier New', monospace;
      font-size: 13px;
      background-color: #f8f9fa;
      padding: 10px;
    }

    .receipt {
      background: #fff;
      width: 80mm; /* small receipt width */
      margin: auto;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    .header {
      text-align: center;
      border-bottom: 1px dashed #999;
      padding-bottom: 5px;
      margin-bottom: 10px;
    }

    .header h3 {
      font-size: 16px;
      margin-bottom: 0;
    }

    .header p {
      margin: 0;
      font-size: 11px;
    }

    .details, .totals, .footer {
      font-size: 12px;
      margin-top: 8px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 4px 0;
    }

    th {
      border-bottom: 1px dashed #999;
      font-weight: bold;
    }

    td:last-child, th:last-child {
      text-align: right;
    }

    .totals td {
      font-weight: bold;
      padding-top: 4px;
    }

    .footer {
      text-align: center;
      border-top: 1px dashed #999;
      margin-top: 10px;
      padding-top: 5px;
      font-size: 11px;
    }

    .print-btn {
      text-align: center;
      margin-top: 10px;
    }

    @media print {
      .print-btn {
        display: none;
      }
      body {
        background: #fff;
        margin: 0;
      }
      .receipt {
        border: none;
        width: 100%;
        box-shadow: none;
      }
    }
  </style>
</head>
<body>

  <div class="receipt">
    <div class="header">
      <h3>CTtaste</h3>
      <p>Delicious Meals, Fast Delivery!</p>
      <p>📍 12 Food Lane, Lagos</p>
      <p>☎ ‪+234 800 123 4567‬</p>
      <hr style="border: none; border-top: 1px dashed #999;">
      <p><strong>ORDER RECEIPT</strong></p>
    </div>

    <div class="details">
      <p><strong>Order ID:</strong> #CTT12345</p>
      <p><strong>Date:</strong> Oct 26, 2025  |  <strong>Cashier:</strong> Admin</p>
      <p><strong>Customer:</strong> John Doe</p>
      <p><strong>Phone:</strong> ‪+234 810 555 9999‬</p>
    </div>

    <table>
      <thead>
        <tr>
          <th>Item</th>
          <th>Qty</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Jollof Rice</td>
          <td>2</td>
          <td>₦5,000</td>
        </tr>
        <tr>
          <td>Fried Plantain</td>
          <td>1</td>
          <td>₦1,000</td>
        </tr>
        <tr>
          <td>Water</td>
          <td>2</td>
          <td>₦600</td>
        </tr>
      </tbody>
    </table>

    <table class="totals">
      <tr>
        <td>Subtotal:</td>
        <td class="text-end">₦6,600</td>
      </tr>
      <tr>
        <td>Delivery Fee:</td>
        <td class="text-end">₦500</td>
      </tr>
      <tr>
        <td>Tax (5%):</td>
        <td class="text-end">₦330</td>
      </tr>
      <tr>
        <td><strong>Total:</strong></td>
        <td class="text-end"><strong>₦7,430</strong></td>
      </tr>
      <tr>
        <td>Payment:</td>
        <td class="text-end">Paid (Card)</td>
      </tr>
    </table>

    <div class="footer">
      <p>✨ Thank you for ordering with CTtaste ✨</p>
      <p>Visit again!</p>
    </div>

    <div class="print-btn">
      <button class="btn btn-sm btn-dark" onclick="window.print()">🖨 Print Receipt</button>
    </div>
  </div>

</body>
</html>