$(document).ready(function () {
    const baseUrl = "https://dummyjson.com/products";
    const categoryUrl = "https://dummyjson.com/products/categories";
    let limit = 12;
    let currentPage = 0;
    let currentCategory = '';
    let total = 0;

    //load category
    $.ajax({
        url: categoryUrl,
        method: 'GET',
        success: function (categories) {
            for (let category of categories) {
                $('#categorySelect').append(`<option value="${category.slug}">${category.name}</option>`);
            }
        }
    });



    // on category change
    $('#categorySelect').on('change', function () {
        currentCategory = $(this).val();
        currentPage = 1;
        getProducts(currentCategory, currentPage);
    });

    // intial load (all product)
    getProducts('', currentPage);

    function getProducts(category, page) {
        let skip = page * limit;
        let url = category ? `${baseUrl}/category/${category}` : baseUrl;
        let data = category ? { limit, skip } : { limit, skip };

    $.ajax({
        url: url,
        method: 'GET',
        data: data,
        success: function (response) {
            let products = response.products;
            total = response.total;
            renderProducts(products, page, total);

        }
    });
}

function renderProducts(products, page, total){
    let html = '<div class="row">';

        for (let product of products) {
            html += `
            <div class="col col-md-4 my-3 shadow-sm">
                <a herf="#">
                    <div class="card">
                        <div class="card-img d-flex justify-content-center">
                            <img src="${product.thumbnail}" class="card-img-top w-50">
                        </div>

                
                        <div class="card-body">
                            <h5 class="card-title pro-title">${product.title }</h5>
                            <p class="card-text pro-cat"><strong>Product-Category :</strong>${product.category}</p>
                            <p class="card-text pro-desc"><strong>Product-Description :</strong>${product.description}</p>
                            <p class="card-text pro-desc"><strong>Product-Discount :</strong>${product.discountPercentage}</p>
                            <p class="card-text pro-desc"><strong>Product-Rating :</strong>${product.rating}</p>
                            <p class="card-text pro-desc"><strong>Product-Price :</strong>${product.price}</p>
                           <button type="button" class="btn btn-primary"><a style="color:white; text-decoration:none" href="./details.php?id=${product.id}">veiw Details</a></button>
                        </div>

                    </div>
                </a>
            </div>`;
        }

        html += '</div>';
        
        html +=`
        <div class="d-flex justify-content-between mt-4">
        <button id="prevBtn" class="btn btn-primary" ${page === 0 ? 'disabled' : ''}>Previous</button>
        <button id="nextBtn" class="btn btn-primary" ${(page + 1) * limit >= total ? 'disabled' : ''}>Next</button>
        </div>`;

        $('#products').html(html);

        $('#prevBtn').click(function(){
            if(currentPage > 0){
                currentPage--;
                getProducts(currentCategory, currentPage);
            }
        });

        $('#nextBtn').click(function(){
            if((currentPage+1)*limit<total){
                currentPage++;
                getProducts(currentCategory, currentPage);
            }
        });
    }

//     function displayRating(rating) {
//         rating = prompt(parseInt("enter a number"));
//   let stars = "";

//   for (let i = 1; i <= 5; i++) {
//     if (i <= rating) {
//       stars += "★"; // Filled star
//     } else {
//       stars += "☆"; // Empty star
//     }
//   }

//   return stars;
// }

// // Example usage:
// console.log(displayRating(2));  // Output: ★★★☆☆

});