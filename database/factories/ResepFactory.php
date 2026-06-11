<?php

namespace Database\Factories;

use App\Models\Resep;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ResepFactory extends Factory
{
    public function definition(): array
    {
        $recipes = [
            [
                'judul' => 'Nasi Goreng Kampung Pedas',
                'deskripsi' => "Bahan-bahan:\n- 2 piring nasi dingin\n- 3 siung bawang merah & 2 siung bawang putih (haluskan)\n- 5 buah cabai rawit merah (iris)\n- 1 butir telur ayam\n- 2 sdm kecap manis\n- Garam, kaldu bubuk, dan merica secukupnya\n- Minyak goreng untuk menumis\n\nCara membuat:\n1. Panaskan minyak, tumis bawang merah, bawang putih, dan cabai rawit hingga harum.\n2. Masukkan telur, buat orak-arik.\n3. Masukkan nasi dingin, aduk rata.\n4. Tambahkan kecap manis, garam, kaldu bubuk, dan merica. Aduk hingga rata dan matang.\n5. Sajikan hangat dengan kerupuk."
            ],
            [
                'judul' => 'Sate Ayam Madura Bumbu Kacang',
                'deskripsi' => "Bahan-bahan:\n- 500g daging ayam (potong dadu)\n- Tusuk sate secukupnya\n- 150g kacang tanah goreng (haluskan)\n- 3 siung bawang putih & 4 siung bawang merah (haluskan)\n- 2 butir kemiri\n- 3 sdm kecap manis\n- Gula merah, garam, dan air secukupnya\n\nCara membuat:\n1. Tusuk potongan ayam ke tusuk sate.\n2. Tumis bawang, kemiri, dan kacang tanah yang sudah dihaluskan. Tambahkan air, kecap, gula merah, dan garam. Masak hingga mengental dan mengeluarkan minyak.\n3. Ambil sedikit bumbu kacang, campur kecap manis, lumuri ke sate ayam.\n4. Bakar sate hingga matang merata sambil dibolak-balik.\n5. Sajikan sate dengan siraman bumbu kacang sisa dan irisan bawang merah."
            ],
            [
                'judul' => 'Soto Ayam Lamongan Gurih',
                'deskripsi' => "Bahan-bahan:\n- 1 ekor ayam kampung (potong 4)\n- 2 liter air\n- 3 lembar daun jeruk & 2 batang serai (memarkan)\n- Bumbu halus: 8 bawang merah, 5 bawang putih, 3 kemiri, 2 cm kunyit, 2 cm jahe, 1 sdt ketumbar\n- Pelengkap: soun, tauge, kol iris, irisan daun seledri, koya kerupuk udang\n\nCara membuat:\n1. Rebus ayam hingga empuk, sisihkan kaldunya.\n2. Tumis bumbu halus bersama daun jeruk dan serai hingga matang.\n3. Masukkan tumisan bumbu ke dalam air rebusan ayam. Didihkan kembali.\n4. Angkat ayam, suwir-suwir dagingnya.\n5. Tata soun, kol, tauge, dan ayam suwir di mangkuk. Siram kuah soto panas, taburkan seledri dan koya."
            ],
            [
                'judul' => 'Es Teh Manis Segar',
                'deskripsi' => "Bahan-bahan:\n- 1 kantong teh celup\n- 200 ml air panas\n- 2 sdm gula pasir (sesuai selera)\n- Es batu secukupnya\n\nCara membuat:\n1. Seduh teh celup dalam air panas hingga warnanya pekat.\n2. Masukkan gula pasir, aduk rata hingga larut.\n3. Siapkan gelas tinggi berisi es batu.\n4. Tuang teh manis hangat ke dalam gelas berisi es batu.\n5. Sajikan segera selagi dingin."
            ],
            [
                'judul' => 'Martabak Manis Cokelat Keju',
                'deskripsi' => "Bahan-bahan:\n- 250g tepung terigu\n- 300 ml air hangat\n- 1 sdt ragi instan\n- 2 sdm gula pasir\n- 1 butir telur\n- 1/2 sdt baking soda\n- Toping: margarin, susu kental manis, meises cokelat, keju parut\n\nCara membuat:\n1. Campur terigu, air hangat, ragi, dan gula. Diamkan 30 menit hingga berbusa.\n2. Kocok telur dan baking soda, masukkan ke adonan terigu, aduk rata.\n3. Panaskan teflon anti lengket, tuang adonan, bentuk pinggiran. Masak dengan api kecil hingga berlubang-lubang.\n4. Taburkan gula pasir sedikit, tutup teflon hingga permukaan matang.\n5. Angkat, oles margarin selagi panas, beri keju parut, cokelat meises, dan susu kental manis. Lipat dan potong-potong."
            ],
            [
                'judul' => 'Es Campur Spesial Nusantara',
                'deskripsi' => "Bahan-bahan:\n- 100g cincau hitam (potong dadu)\n- 1 buah alpukat (kerok dagingnya)\n- 100g kolang-kaling (rebus)\n- 50g pacar cina (rebus)\n- Susu kental manis putih secukupnya\n- Sirup cocopandan merah secukupnya\n- Es serut secukupnya\n\nCara membuat:\n1. Siapkan mangkuk saji.\n2. Tata cincau hitam, alpukat, kolang-kaling, dan pacar cina.\n3. Beri es serut yang menggunung di atasnya.\n4. Siram dengan sirup merah cocopandan dan susu kental manis.\n5. Sajikan es campur segar untuk hidangan penutup."
            ],
            [
                'judul' => 'Bubur Ayam Cirebon',
                'deskripsi' => "Bahan-bahan:\n- 200g beras (cuci bersih)\n- 1,5 liter air kaldu ayam\n- 1 batang serai (memarkan)\n- 1 lembar daun salam\n- Kuah kuning: tumisan bawang merah, bawang putih, kunyit, kemiri, ketumbar halus disiram air kaldu\n- Pelengkap: ayam suwir, cakwe, kerupuk, kacang kedelai goreng, seledri, kecap manis, sambal\n\nCara membuat:\n1. Rebus beras dengan air kaldu ayam, serai, salam, dan garam sambil diaduk hingga beras menjadi bubur kental.\n2. Siapkan kuah kuning dengan merebus bumbu halus kuah kuning dengan air kaldu hingga harum.\n3. Sajikan bubur di mangkuk.\n4. Beri topping ayam suwir, cakwe iris, kacang kedelai, dan daun seledri.\n5. Siram sedikit kuah kuning hangat, lengkapi dengan kecap manis dan kerupuk."
            ],
            [
                'judul' => 'Pancake Pisang Praktis',
                'deskripsi' => "Bahan-bahan:\n- 2 buah pisang ambon matang (lumatkan)\n- 1 butir telur ayam\n- 4 sdm tepung terigu\n- 1 sdm mentega cair\n- Madu atau sirup mapel untuk saji\n\nCara membuat:\n1. Campurkan lumatan pisang, telur, terigu, dan mentega cair dalam wadah, aduk rata.\n2. Panaskan wajan anti lengket (oles margarin tipis jika perlu).\n3. Tuang satu sendok sayur adonan ke wajan.\n4. Panggang hingga kecokelatan di kedua sisi dengan api kecil.\n5. Angkat dan sajikan hangat dengan kucuran madu."
            ],
            [
                'judul' => 'Rendang Daging Sapi Padang',
                'deskripsi' => "Bahan-bahan:\n- 1 kg daging sapi (potong sesuai selera)\n- 1 liter santan kental & 1 liter santan encer\n- 2 lembar daun kunyit, 3 serai, 4 daun jeruk\n- Bumbu halus: 150g bawang merah, 50g bawang putih, 200g cabai keriting, 3 cm jahe, 3 cm lengkuas, 1 sdt ketumbar, merica, garam\n\nCara membuat:\n1. Rebus santan encer bersama bumbu halus dan dedaunan sambil diaduk hingga mendidih.\n2. Masukkan daging sapi, masak dengan api sedang hingga air menyusut.\n3. Tuangkan santan kental, kecilkan api, aduk perlahan agar santan tidak pecah.\n4. Masak terus berjam-jam sambil diaduk sesekali hingga minyaknya keluar dan bumbu berubah menjadi cokelat kehitaman.\n5. Angkat dan sajikan rendang Padang yang otentik."
            ],
            [
                'judul' => 'Ayam Goreng Lengkuas',
                'deskripsi' => "Bahan-bahan:\n- 1 kg ayam (potong-potong)\n- 150g lengkuas parut\n- 2 lembar daun salam & 2 serai\n- Bumbu halus: 8 bawang merah, 6 bawang putih, 3 cm kunyit, 4 kemiri, 1 sdt ketumbar, garam\n- Air secukupnya\n\nCara membuat:\n1. Campur ayam dengan lengkuas parut, bumbu halus, daun salam, serai, dan sedikit air di wajan.\n2. Ungkep ayam dengan api sedang-kecil hingga bumbu meresap dan air menyusut habis.\n3. Panaskan minyak goreng yang cukup banyak.\n4. Goreng ayam hingga kuning kecokelatan, angkat.\n5. Goreng sisa bumbu lengkuas parut ungkepan hingga kering kecokelatan. Taburkan di atas ayam goreng."
            ]
        ];

        // Pick a recipe or fallback to fake sentence if list run out
        $index = fake()->unique(true)->numberBetween(0, count($recipes) - 1);
        
        // In case index is out of bounds or unique generator exhausted
        if ($index === null || $index >= count($recipes)) {
            $title = fake()->sentence(3);
            $desc = fake()->text(400);
        } else {
            $recipe = $recipes[$index];
            $title = $recipe['judul'];
            $desc = $recipe['deskripsi'];
        }

        return [
            'judul' => $title,
            'slug' => Str::slug($title) . '-' . rand(100, 999),
            'author_id' => User::factory(),
            'kategori_id' => Kategori::factory(),
            'deskripsi' => $desc,
        ];
    }
}
