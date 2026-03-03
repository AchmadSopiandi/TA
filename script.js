document.addEventListener("DOMContentLoaded", function () {

    /* ========================= */
    /*        DARK MODE          */
    /* ========================= */

    const btnTheme = document.getElementById("btn-theme");

    if (btnTheme) {
        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
            btnTheme.innerText = "Mode Terang";
        }

        btnTheme.addEventListener("click", function () {
            document.body.classList.toggle("dark-mode");

            if (document.body.classList.contains("dark-mode")) {
                localStorage.setItem("theme", "dark");
                btnTheme.innerText = "Mode Terang";
            } else {
                localStorage.removeItem("theme");
                btnTheme.innerText = "Mode Gelap";
            }
        });
    }


    /* ========================= */
    /*           BELI            */
    /* ========================= */

    document.querySelectorAll(".btn-detail").forEach(function (btn) {

        btn.addEventListener("click", function () {

            const card = btn.closest(".card-body");
            const stokText = card.querySelector(".stok-text");
            let stok = parseInt(stokText.innerText.replace("Stok: ", ""));

            if (stok > 0) {
                stok--;
                stokText.innerText = "Stok: " + stok;

                const namaProduk = card.querySelector(".card-title").innerText;
                alert("Berhasil membeli " + namaProduk);
            } else {
                alert("Stok Habis!");
                btn.disabled = true;
            }

        });

    });


    /* ========================= */
    /*      WISHLIST SYSTEM      */
    /* ========================= */

    function getWishlist() {
        const data = sessionStorage.getItem("wishlist");
        return data ? JSON.parse(data) : [];
    }

    function saveWishlist(data) {
        sessionStorage.setItem("wishlist", JSON.stringify(data));
    }

    function updateWishlistCount() {
        const wishlist = getWishlist();
        const badge = document.getElementById("wishlist-count");
        if (badge) {
            badge.innerText = wishlist.length;
        }
    }

    window.tampilkanWishlist = function () {

        const daftar = document.getElementById("daftar-wishlist");
        daftar.innerHTML = "";

        const wishlist = getWishlist();

        if (wishlist.length === 0) {
            const li = document.createElement("li");
            li.className = "list-group-item text-center";
            li.innerText = "Wishlist kosong";
            daftar.appendChild(li);
            return;
        }

        wishlist.forEach(function (item, index) {

            const li = document.createElement("li");
            li.className =
                "list-group-item d-flex justify-content-between align-items-center";

            const span = document.createElement("span");
            span.innerText = item;

            const btnHapus = document.createElement("button");
            btnHapus.className = "btn btn-sm btn-danger";
            btnHapus.innerText = "Hapus";

            btnHapus.addEventListener("click", function () {
                hapusItem(index);
            });

            li.appendChild(span);
            li.appendChild(btnHapus);
            daftar.appendChild(li);

        });
    };

    function hapusItem(index) {
        const wishlist = getWishlist();
        wishlist.splice(index, 1);
        saveWishlist(wishlist);
        updateWishlistCount();
        tampilkanWishlist();
    }

    document.querySelectorAll(".btn-wishlist").forEach(function (btn) {

        btn.addEventListener("click", function () {

            const card = btn.closest(".card-body");
            const namaProduk =
                card.querySelector(".card-title").innerText;

            const wishlist = getWishlist();
            wishlist.push(namaProduk);

            saveWishlist(wishlist);
            updateWishlistCount();

            alert(namaProduk + " ditambahkan ke Wishlist");

        });

    });

    updateWishlistCount();

});