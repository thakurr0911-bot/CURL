<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>cURL PUT Request Example</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="max-w-5xl mx-auto mt-10 p-6 bg-white rounded shadow">
        <h3 class="text-3xl font-bold text-center text-green-700 mb-6">cURL PUT Response </h3>

        <?php
        $ch = curl_init();

        $putData = [
            'title' => 'Updated Product Title',
            'price' => 49.99,
            'description' => 'This product has been updated using PUT request.',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSyMqV2Ah-DT1lTy3VEPRXAC97EDrDwShxFBK1ejoMrS3r3qsJuHgnd_4s&s',
            'category' => 'clothing'
        ];

        curl_setopt($ch, CURLOPT_URL, "https://fakestoreapi.com/products/1");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($putData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo '<p class="text-red-600 font-semibold">Error: ' . curl_error($ch) . '</p>';
        } else {
            $data = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                echo '<table class="table-auto w-full border border-gray-300">';
                echo '<thead class="bg-green-200">';
                echo '<tr>';
                echo '<th class="border px-4 py-2">Title</th>';
                echo '<th class="border px-4 py-2">Price</th>';
                echo '<th class="border px-4 py-2">Description</th>';
                echo '<th class="border px-4 py-2">Category</th>';
                echo '<th class="border px-4 py-2">Image</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody class="bg-green-50">';
                echo '<tr>';
                echo '<td class="border px-4 py-2">' . htmlspecialchars($data['title']) . '</td>';
                echo '<td class="border px-4 py-2">$' . htmlspecialchars($data['price']) . '</td>';
                echo '<td class="border px-4 py-2">' . htmlspecialchars($data['description']) . '</td>';
                echo '<td class="border px-4 py-2">' . htmlspecialchars($data['category']) . '</td>';
                echo '<td class="border px-4 py-2"><img src="' . htmlspecialchars($data['image']) . '" class="h-16 w-auto" alt="Updated Product" /></td>';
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