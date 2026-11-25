<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Pagination with Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .data-container {
        list-style-type: none;
        padding: 0;
    }

    .data-container li {
        padding: 10px;
        margin: 5px 0;
        background-color: #f2f2f2;
    }
    </style>
</head>

<body>

    <div id="data-container"></div>

    <!-- Pagination Buttons -->
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center" id="pagination-container">
            <li class="page-item" id="prev-page">
                <a class="page-link" href="javascript:void(0)">Previous</a>
            </li>
            <!-- Dynamic Page Numbers Will Be Inserted Here -->
            <li class="page-item" id="next-page">
                <a class="page-link" href="javascript:void(0)">Next</a>
            </li>
        </ul>
    </nav>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        const data = [
            "Item 1", "Item 2", "Item 3", "Item 4", "Item 5",
            "Item 6", "Item 7", "Item 8", "Item 9", "Item 10",
            "Item 11", "Item 12", "Item 13", "Item 14", "Item 15"
        ];
        const itemsPerPage = 5;
        let currentPage = 1;
        const totalPages = Math.ceil(data.length / itemsPerPage);

        function displayData(page) {
            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = page * itemsPerPage;
            const pageData = data.slice(startIndex, endIndex);

            const dataContainer = $('#data-container');
            dataContainer.empty();
            pageData.forEach(item => {
                dataContainer.append(`<li>${item}</li>`);
            });
        }

        function setupPagination() {
            const paginationContainer = $('#pagination-container');
            paginationContainer.find('.page-number').remove(); // Remove old page numbers

            // Generate page number buttons dynamically
            for (let i = 1; i <= totalPages; i++) {
                const pageItem = `<li class="page-item page-number ${i === currentPage ? 'active' : ''}">
                                    <a class="page-link" href="javascript:void(0)">${i}</a>
                                  </li>`;
                $('#next-page').before(pageItem);
            }

            // Handle 'Previous' button state
            $('#prev-page').toggleClass('disabled', currentPage === 1);
            // Handle 'Next' button state
            $('#next-page').toggleClass('disabled', currentPage === totalPages);
        }

        // Event listeners for pagination buttons
        $('#pagination-container').on('click', '.page-link', function() {
            const clickedPage = $(this).text();

            if (clickedPage === 'Previous' && currentPage > 1) {
                currentPage--;
            } else if (clickedPage === 'Next' && currentPage < totalPages) {
                currentPage++;
            } else if (!isNaN(clickedPage)) {
                currentPage = parseInt(clickedPage);
            }

            displayData(currentPage);
            setupPagination();
        });

        // Initial load
        displayData(currentPage);
        setupPagination();
    });
    </script>

</body>

</html>