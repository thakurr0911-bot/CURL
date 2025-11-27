<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Pagination</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        table td img {
            mix-blend-mode: darken;
        }
    </style>
</head>

<body>
    <div class="grid gap-3 p-4">
        <h3 class="text-4xl text-center text-orange-700">Curl response with PHP GET</h3>
        <div class="border border-gray-300 rounded p-4 bg-yellow-50 shadow-md">

            <?php
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://fakestoreapi.com/products");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                echo 'Error: ' . curl_error($ch);
            } else {
                $dataArray = json_decode($response, true);

                if (json_last_error() === JSON_ERROR_NONE) {
                    $totalItems = count($dataArray);
                    $itemsPerPage = isset($_GET['itemsPerPage']) && is_numeric($_GET['itemsPerPage']) ? (int)$_GET['itemsPerPage'] : 5;
                    $totalPages = ceil($totalItems / $itemsPerPage);

                    $currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
                    if ($currentPage < 1) $currentPage = 1;
                    if ($currentPage > $totalPages) $currentPage = $totalPages;

                    $offset = ($currentPage - 1) * $itemsPerPage;
                    $pagedData = array_slice($dataArray, $offset, $itemsPerPage);

                    echo '<table class="table-auto border border-gray-300 w-full text-left">';
                    echo '<thead class="text-gray-500">';
                    echo '<tr class="bg-lime-300">';
                    echo '<th class="border border-gray-300 px-4 py-2">Product Title</th>';
                    echo '<th class="border border-gray-300 px-4 py-2">Price</th>';
                    echo '<th class="border border-gray-300 px-4 py-2">Description</th>';
                    echo '<th class="border border-gray-300 px-4 py-2">Category</th>';
                    echo '<th class="border border-gray-300 px-4 py-2">Image</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody class="bg-green-100">';

                    foreach ($pagedData as $item) {
                        echo '<tr>';
                        echo '<td class="border border-gray-300 px-4 py-2">' . htmlspecialchars($item['title']) . '</td>';
                        echo '<td class="border border-gray-300 px-4 py-2">$' . htmlspecialchars($item['price']) . '</td>';
                        echo '<td class="border border-gray-300 px-4 py-2">' . htmlspecialchars($item['description']) . '</td>';
                        echo '<td class="border border-gray-300 px-4 py-2">' . htmlspecialchars($item['category']) . '</td>';
                        echo '<td class="border border-gray-300 px-4 py-2"><img src="' . htmlspecialchars($item['image']) . '" class="h-16 w-auto" /></td>';
                        echo '</tr>';
                    }

                    echo '</tbody>';
                    echo '</table>';
                    echo '<div class="flex  justify-end gap-3">';
                    echo '<form method="GET" class=" flex justify-end items-center gap-2 mt-4">';
                    echo '<label for="itemsPerPage" class="text-gray-700 font-medium">Items per page:</label>';
                    echo '<select name="itemsPerPage" id="itemsPerPage" class="border border-gray-300  py-1 rounded bg-lime-100">';
                    foreach ([5, 10, 15, 20] as $option) {
                        $selected = $itemsPerPage == $option ? 'selected' : '';
                        echo "<option value=\"$option\" $selected>$option</option>";
                    }
                    echo '</select>';
                    echo "<input type='hidden' name='page' value='$currentPage'>";
                    echo '<button type="submit" class="ml-2 bg-lime-500 text-white px-3 py-1 rounded">Apply</button>';
                    echo '</form>';
                    echo '<div class="flex justify-end space-x-2 mt-4">';
                    if ($currentPage > 1) {
                        echo '<a href="?page=' . ($currentPage - 1) . '&itemsPerPage=' . $itemsPerPage . '" class="px-3 py-1 bg-lime-300 text-white rounded">Previous</a>';
                    }

                    for ($i = 1; $i <= $totalPages; $i++) {
                        $activeClass = $i === $currentPage ? ' bg-yellow-500' : ' bg-lime-600';
                        echo '<a href="?page=' . $i . '&itemsPerPage=' . $itemsPerPage . '" class="px-3 py-1 rounded text-white' . $activeClass . '">' . $i . '</a>';
                    }

                    if ($currentPage < $totalPages) {
                        echo '<a href="?page=' . ($currentPage + 1) . '&itemsPerPage=' . $itemsPerPage . '" class="px-3 py-1 bg-lime-300 text-white rounded">Next</a>';
                    }
                    echo '</div>';
                    echo '</div>';
                } else {
                    echo 'JSON decode error: ' . json_last_error_msg();
                }
            }

            curl_close($ch);
            ?>

        </div>
    </div>
</body>

</html>