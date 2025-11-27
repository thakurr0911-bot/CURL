<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>cURL DELETE Request Example</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        ol li img {
            mix-blend-mode: darken;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded shadow">
        <h3 class="text-3xl font-bold text-center text-red-600 mb-6">cURL DELETE Request Response</h3>

        <?php
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://fakestoreapi.com/products/1");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo '<p class="text-red-600 font-semibold">Error: ' . curl_error($ch) . '</p>';
        } else {
            $data = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                echo '<div class="p-4 bg-red-100 border border-red-300 rounded">';
                echo '<p class="text-lg text-red-700 font-semibold mb-2">Deleted Product Details:</p>';
                echo '<ol class="list-inside text-gray-700">';
                echo '<li><strong>ID:</strong> ' . htmlspecialchars($data['id'] ?? 'N/A') . '</li>';
                echo '<li><strong>Title:</strong> ' . htmlspecialchars($data['title'] ?? 'N/A') . '</li>';
                echo '<li><strong>Price:</strong> $' . htmlspecialchars($data['price'] ?? 'N/A') . '</li>';
                echo '<li><strong>Description:</strong> ' . htmlspecialchars($data['description'] ?? 'N/A') . '</li>';
                echo '<li><strong>Category:</strong> ' . htmlspecialchars($data['category'] ?? 'N/A') . '</li>';
                echo '<li><strong>Image:</strong><br><img src="' . htmlspecialchars($data['image'] ?? '') . '" class="h-20 mt-2" alt="Deleted Product Image"></li>';
                echo '</ol>';
                echo '</div>';
            } else {
                echo '<p class="text-yellow-600 font-semibold">Invalid or empty response.</p>';
            }
        }

        curl_close($ch);
        ?>
    </div>
</body>

</html>