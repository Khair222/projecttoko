<script>

// ssynchronous artinya menunggu selesainya bagian produk yang lain

async function fetchData(){
    response = await fetch('http://localhost/toko/Admin/produk-api.php')
    data = await response.json()
    console.log(data)
}

fetchData()
</script>