const listOutlet = [
    {
      kota: "Surakarta",
      cabang: [
        {
          nama: "Outlet UD01-Kota Barat",
          barberman: ["DIANIEL", "THOMAS", "BUDI"],
        },
        {
          nama: "Outlet UD02-Kota Barat",
          barberman: ["RENO", "JAJANG", "WAHYU"],
        },
      ],
    },
    {
      kota: "Sukoharjo",
      cabang: [
        {
          nama: "Outlet UD01-Kota Selatan",
          barberman: ["JAFAR", "TONI", "REHAN"],
        },
        {
          nama: "Outlet UD02-Kota Selatan",
          barberman: ["ANGGA", "JARUENCHAI", "TITO"],
        },
      ],
    },
    {
      kota: "Karanganyar",
      cabang: [
        {
          nama: "Outlet UD01-Kota Timur",
          barberman: ["ADI", "BUDI", "ANDI"],
        },
        {
          nama: "Outlet UD02-Kota Timur",
          barberman: ["CAHYO", "ILHAM", "RENDI"],
        },
      ],
    },
  ];
  
  const namaa = document.querySelector("#kota");
  const outletElement = document.getElementById("outlet");
  const kangCukur = document.querySelector("#barberman");
  
  namaa.addEventListener("change", () => {
    const selectedKota = namaa.value;
  
    // Menghapus elemen-elemen outlet yang sebelumnya
    outletElement.innerHTML = "";
    kangCukur.innerHTML = "";
  
    // Menambahkan opsi default "Pilih" untuk elemen outlet
    const defaultOptionOutlet = document.createElement("option");
    defaultOptionOutlet.text = "--pilih--";
    outletElement.appendChild(defaultOptionOutlet);
  
    // Menambahkan opsi default "Tidak" untuk elemen barberman
    const defaultOptionBarberman = document.createElement("option");
    defaultOptionBarberman.text = "Tidak ada";
    kangCukur.appendChild(defaultOptionBarberman);
  
    listOutlet.forEach((item) => {
      if (item.kota === selectedKota) {
        item.cabang.forEach((cabang) => {
          const newOption = document.createElement("option");
          newOption.innerHTML = cabang.nama; // Mengambil nama cabang
          outletElement.appendChild(newOption);
        });
      }
    });
  });
  
  outletElement.addEventListener("change", () => {
    const selectedCabang = outletElement.value;
  
    // Menghapus elemen-elemen barberman yang sebelumnya
    kangCukur.innerHTML = "";
  
    if (selectedCabang !== "Pilih") {
      listOutlet.forEach((item) => {
        const selectedCabangData = item.cabang.find(
          (cabang) => cabang.nama === selectedCabang
        );
        if (selectedCabangData) {
          // Menambahkan opsi default "Tidak" untuk elemen barberman
          const defaultOptionBarberman = document.createElement("option");
          defaultOptionBarberman.text = "Tidak";
          kangCukur.appendChild(defaultOptionBarberman);
  
          selectedCabangData.barberman.forEach((barberman) => {
            const newOption = document.createElement("option");
            newOption.innerHTML = barberman;
            kangCukur.appendChild(newOption);
          });
        }
      });
    }
  });
  