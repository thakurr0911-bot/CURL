<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>cURL POST Response Display</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="max-w-5xl mx-auto mt-10 p-6 bg-white rounded shadow">
        <h3 class="text-3xl font-bold text-center text-orange-600 mb-6">cURL POST Response</h3>

        <?php
        $ch = curl_init();

        $postData = [
            'title' => 'Test Product',
            'price' => 29.99,
            'description' => 'A test product created via curl POST.',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTc9APxkj0xClmrU3PpMZglHQkx446nQPG6lA&s',
            'category' => 'electronics'
        ];

        curl_setopt($ch, CURLOPT_URL, "https://fakestoreapi.com/products");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo '<p class="text-red-500 font-semibold">Error: ' . curl_error($ch) . '</p>';
        } else {
            $data = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                echo '<table class="table-auto w-full border border-gray-300">';
                echo '<thead class="bg-blue-200">';
                echo '<tr>';
                echo '<th class="border px-4 py-2">Title</th>';
                echo '<th class="border px-4 py-2">Price</th>';
                echo '<th class="border px-4 py-2">Description</th>';
                echo '<th class="border px-4 py-2">Category</th>';
                echo '<th class="border">Image</th>'; 
                echo '</tr>';
                echo '</thead>';
                echo '<tbody class="bg-blue-50">';
                echo '<tr>';
                echo '<td class="border px-4 py-2">' . htmlspecialchars($data['title']) . '</td>';
                echo '<td class="border px-4 py-2">$' . htmlspecialchars($data['price']) . '</td>';
                echo '<td class="border px-4 py-2">' . htmlspecialchars($data['description']) . '</td>';
                echo '<td class="border px-4 py-2">' . htmlspecialchars($data['category']) . '</td>';
                echo '<td class="border p-2"><img src="' . htmlspecialchars($data['image']) . '" class="container" alt="Product Image" /></td>';
                echo '</tr>';
                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<p class="text-yellow-600 font-semibold">Invalid response format or no data returned.</p>';
            }
        }

        curl_close($ch);
        ?>
    </div>
</body>

</html>