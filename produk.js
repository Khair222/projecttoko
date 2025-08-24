var statuscentang = false

//setting dulu rupiahnya
formatRp = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,//membuang angka desimal
    maximumFractionDigits: 0
    });


//tampilkan di console
//console.log(produk);

function cetak(target,objek){
    target = document.querySelector(target);
    
    //format harga menjadi rupiah
    price = formatRp.format(objek.harga);

    target.innerHTML += `
    <div class="produk">
            <h1>${objek.nama}</h1>
            <img src="image/${objek.gambar}">
            <p>${objek.deskripsi}</p>
            <h3>${price} </h3>
            <button>Beli</button>
        </div>`
}


// cetak("main", produk[0]);
// cetak("main", produk[1]);
// cetak("main", produk[2]);
// cetak("main", produk[3]);
// cetak("main", produk[4]);


function panggil_cetak(){

    main.innerHTML= "";

        for(i=0; i<produk.length; i++){
            //ambil harganya dulu
            let hargaproduk = produk[i].harga;

            // ambil centang hidup
            if(statuscentang == true){
                // tampil produk dengan harga di atas 3000000
                if (hargaproduk > 3000000){
                cetak("main", produk[i]);
            }
        }

        else{
            // tampilsemua produk
            cetak("main", produk[i]);
        }
    }
}

// menambahkan event dari js(addeventlistener)
// element target adalah checkbox dengan id = "batas1"
batas1.addEventListener("change", function(){
    // apabila checkbox centannya hidup
    if(this.checked == true) statuscentang = true ;
    //apabila checbox centangnya 
    else statuscentang = false ;
    
    //cetak ulang
    panggil_cetak(); 
})

// mula-mula ambil data json dari produk-api.php
api_URL = "https://user1.sosmedacademy.com/Admin/produk-api.php";
console.log(api_URL)
var produk

async function ambilData() {
    response =   await fetch(api_URL)
    produk = await response.json()
    panggil_cetak()
}

ambilData()
