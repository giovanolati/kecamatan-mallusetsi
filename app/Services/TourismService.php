<?php

namespace App\Services;

use App\Models\Profile;
use Illuminate\Support\Facades\File;

class TourismService
{
    /**
     * Data default 5 Objek Wisata Unggulan Kecamatan Mallusetasi
     */
    public static function getDefaultDestinations(): array
    {
        return [
            [
                'id' => 'pulau-dutungan',
                'slug' => 'pulau-dutungan',
                'nama' => 'Pulau Dutungan (Pantai Dutungan)',
                'kategori' => 'Wisata Pesisir & Pulau Eksotis',
                'tagline' => 'Permata Tropis Berpasir Putih & Hutan Jati Asri di Selat Makassar',
                'lokasi' => 'Dusun Cilellang / Palanro, Desa Cilellang, Kec. Mallusetasi',
                'desa' => 'Desa Cilellang',
                'latitude' => -4.2045,
                'longitude' => 119.6172,
                'jam_operasional' => '24 Jam (Layanan Perahu Penyeberangan: 07.00 – 18.00 WITA)',
                'tiket_masuk' => 'Rp50.000 / orang (Termasuk karcis masuk & perahu penyeberangan PP)',
                'foto_utama' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Pulau tropis berjarak hanya 5 menit menyeberang perahu dari dermaga daratan Cilellang, menyuguhkan hamparan pasir putih bersih, vegetasi hutan jati yang rindang, dan terumbu karang yang menawan.',
                'deskripsi_paragraf' => [
                    'Pulau Dutungan merupakan salah satu ikon wisata pesisir paling tersohor di Kabupaten Barru, khususnya di wilayah Kecamatan Mallusetasi. Terletak tidak jauh dari garis pantai Desa Cilellang, pulau mungil ini menawarkan suasana tenang dan alami yang sangat kontras dengan hiruk-pikuk perkotaan.',
                    'Daya pikat utama pulau ini terletak pada perpaduan pasir pantai putih yang lembut di bagian pesisirnya dengan rimbunnya hutan pohon jati yang menaungi hampir seluruh daratan pulau. Air laut di sekelilingnya bergradasi toska jernih, memungkinkan pengunjung melihat ikan-ikan karang dan padang lamun dari atas permukaan air.',
                    'Pulau ini sangat cocok bagi keluarga, komunitas fotografi, pencinta alam, hingga pasangan yang mencari ketenangan. Menjelang petang, pemandangan matahari terbenam (sunset) dengan siluet perahu nelayan di cakrawala Selat Makassar menjadi momen magis yang wajib diabadikan.'
                ],
                'daya_tarik' => [
                    'Hamparan pasir putih halus membentang di sepanjang garis pantai pulau',
                    'Kawasan hutan jati teduh yang sejuk untuk bersantai dan pasang hammock',
                    'Spot snorkeling dan perairan dangkal yang aman untuk berenang anak-anak',
                    'Panorama sunset spektakuler menghadap langsung ke Selat Makassar',
                    'Area perkemahan (camping ground) di bawah bintang malam',
                    'Dermaga kayu estetis tempat berlabuh perahu dan berfoto ria'
                ],
                'fasilitas' => [
                    'Cottage & penginapan panggung kayu bernuansa tradisional',
                    'Perahu penyeberangan motor (PP) dari dermaga Cilellang',
                    'Penyewaan kano, ban renang, dan perlengkapan snorkeling',
                    'Gazebo / saung peristirahatan keluarga di bawah pepohonan',
                    'Toilet bilas tawar, kamar mandi umum, dan mushola representatif',
                    'Kantin penyedia hidangan laut segar, kelapa muda, dan aneka minuman',
                    'Area parkir kendaraan roda 2 dan roda 4 di dermaga penyeberangan darat'
                ],
                'tips_berkunjung' => [
                    'Waktu terbaik berkunjung adalah pukul 08.00 pagi atau 15.30 sore untuk menikmati cahaya senja',
                    'Bawa perlengkapan pakaian ganti, tabir surya (sunblock), dan kacamata hitam',
                    'Wajib menjaga kebersihan pulau dengan membawa kembali sampah plastik ke daratan',
                    'Jika ingin berkemah, konfirmasikan kedatangan kepada pengelola dermaga Cilellang terlebih dahulu'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.2045,119.6172',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.2045,119.6172&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'pantai-kupa',
                'slug' => 'pantai-kupa',
                'nama' => 'Pantai Kupa (Kupa Beach)',
                'kategori' => 'Wisata Pantai & Sunset Poros Trans-Sulawesi',
                'tagline' => 'Destinasi Relaksasi Tepi Laut Berbalut Pohon Kelapa Ikonik',
                'lokasi' => 'Dusun Kupa Barat, Desa Kupa, Kec. Mallusetasi (Perbatasan Barru – Parepare)',
                'desa' => 'Desa Kupa',
                'latitude' => -4.1182,
                'longitude' => 119.6231,
                'jam_operasional' => 'Setiap Hari, Pukul 06.00 – 22.00 WITA',
                'tiket_masuk' => 'Rp10.000 / orang (Retribusi kebersihan & pengelolaan desa)',
                'foto_utama' => 'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Pantai primadona pelancong di jalur lintas poros Parepare-Makassar dengan deretan pohon kelapa menjulang, dermaga kayu senja, aneka wahana air, dan kafe santai tepi pantai.',
                'deskripsi_paragraf' => [
                    'Pantai Kupa merupakan salah satu magnet wisata terdepan di gerbang utara Kecamatan Mallusetasi, berbatasan langsung dengan Kota Parepare. Letaknya yang sangat strategis persis di tepi jalan poros Trans-Sulawesi membuat destinasi ini mudah dijangkau oleh siapapun yang melintas.',
                    'Begitu melangkahkan kaki ke kawasan Pantai Kupa, semilir angin pesisir dan jajaran pohon kelapa gading menyambut wisatawan. Pantai ini menyajikan perpaduan rekreasi keluarga yang lengkap: mulai dari bersantai di gazebo tepi pantai, bermain pasir, hingga mencicipi aneka jajanan khas Bugis dan kelapa muda dingin.',
                    'Fasilitas dermaga kayu yang menjorok ke arah laut menjadi spot favorit pengunjung untuk berfoto saat langit senja berubah warna jingga keemasan. Ombak yang tenang berkat posisi teluk menjadikan perairan Pantai Kupa aman untuk berenang bagi berbagai usia.'
                ],
                'daya_tarik' => [
                    'Jajaran pohon kelapa pantai yang rindang dan tertata rapi',
                    'Dermaga kayu ikonik yang menjorok ke perairan laut dangkal',
                    'Pemandangan matahari terbenam (golden hour) yang memesona',
                    'Wahana permainan air banana boat dan perahu wisata nelayan',
                    'Pusat kuliner tepi pantai dengan aneka makanan khas lokal',
                    'Akses sangat mudah, persis di pinggir jalan Trans-Sulawesi'
                ],
                'fasilitas' => [
                    'Kafe dan restoran kuliner laut berkonsep semi-terbuka',
                    'Gazebo-gazebo bambu teduh beratap rumbia di sepanjang bibir pantai',
                    'Kamar bilas air tawar, toilet bersih, dan mushola',
                    'Panggung terbuka untuk acara komunitas atau live music akhir pekan',
                    'Area parkir kendaraan yang sangat luas untuk mobil, motor, dan bus pariwisata',
                    'Spot foto selfie tematik bertuliskan Kupa Beach'
                ],
                'tips_berkunjung' => [
                    'Datang pada sore hari menjelang pukul 16.30 WITA untuk pengalaman sunset terbaik',
                    'Sangat cocok dijadikan titik istirahat (rest area) saat perjalanan jauh lintas Makassar - Toraja/Parepare',
                    'Siapkan kamera atau ponsel untuk mengabadikan pemandangan dermaga senja'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.1182,119.6231',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.1182,119.6231&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'pantai-ujung-batu',
                'slug' => 'pantai-ujung-batu',
                'nama' => 'Pantai Ujung Batu',
                'kategori' => 'Wisata Karang Alami & Nelayan Pesisir',
                'tagline' => 'Eksotisme Gugusan Karang Pesisir & Sentra Ikan Segar Mallawa',
                'lokasi' => 'Kelurahan Mallawa / Palanro, Kec. Mallusetasi',
                'desa' => 'Kelurahan Mallawa',
                'latitude' => -4.1873,
                'longitude' => 119.6265,
                'jam_operasional' => 'Buka 24 Jam Setiap Hari',
                'tiket_masuk' => 'Gratis (Hanya retribusi parkir kendaraan Rp3.000 – Rp5.000)',
                'foto_utama' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Destinasi bahari dengan formasi batu karang alami yang kokoh, deburan ombak berirama, pemandangan aktivitas nelayan tangkap tradisional, dan spot pemancingan favorit warga.',
                'deskripsi_paragraf' => [
                    'Pantai Ujung Batu yang berada di Kelurahan Mallawa menampilkan sisi alamiah pesisir Mallusetasi yang berbeda. Alih-alih hanya berpasir landai, pantai ini dihiasi oleh susunan formasi batuan karang vulkanik purba yang berdiri kokoh menahan deburan ombak Selat Makassar.',
                    'Daya tarik utama Pantai Ujung Batu adalah lanskap pesisirnya yang dramatis saat diabadikan dalam bingkai foto. Di pagi dan sore hari, pengunjung dapat menyaksikan langsung para nelayan lokal menepikan perahu tradisional katir berisikan ikan segar hasil tangkapan semalam.',
                    'Bagi para pehobi memancing, batuan karang di pantai ini adalah spot idaman untuk mendapatkan aneka jenis ikan karang seperti kerapu, kakap batu, dan baronang. Suasana ombak yang berpadu dengan angin laut sepoi-sepoi menjadikannya tempat menenangkan pikiran.'
                ],
                'daya_tarik' => [
                    'Gugusan batuan karang unik tempat memecah ombak laut',
                    'Spot memancing alami dari atas tebing batu tepi pantai',
                    'Interaksi dengan nelayan lokal dan kesempatan membeli ikan segar langsung',
                    'Panorama senja Selat Makassar dengan siluet pulau-pulau kecil di kejauhan',
                    'Suasana tenang, sejuk, dan belum terlalu padat pengunjung'
                ],
                'fasilitas' => [
                    'Gazebo sederhana tempat duduk berteduh pengunjung',
                    'Warung-warung makan kopi tradisional dan olahan hasil laut',
                    'Kamar mandi umum dan tempat bilas air tawar',
                    'Area parkir kendaraan roda dua dan roda empat',
                    'Jalur setapak berbatu yang aman untuk menyusuri tepian karang'
                ],
                'tips_berkunjung' => [
                    'Gunakan alas kaki yang tidak licin (sandal gunung atau sepatu karet) saat menaiki batuan karang',
                    'Perhatikan pasang surut air laut untuk keselamatan saat berada di bibir karang',
                    'Bawa perlengkapan pancing bagi yang hobi memancing ikan'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.1873,119.6265',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.1873,119.6265&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'pantai-lapakaka',
                'slug' => 'pantai-lapakaka',
                'nama' => 'Hutan Pinus & Pantai Lapakaka',
                'kategori' => 'Ekowisata Pesisir & Hutan Pinus Cemara Laut',
                'tagline' => 'Harmoni Kesejukan Pohon Cemara Udang Berpadu Pasir Pantai Teduh',
                'lokasi' => 'Dusun Lapakaka, Desa Bojo / Bojo Baru, Kec. Mallusetasi',
                'desa' => 'Desa Bojo',
                'latitude' => -4.0851,
                'longitude' => 119.6243,
                'jam_operasional' => 'Setiap Hari, Pukul 06.00 – 18.30 WITA',
                'tiket_masuk' => 'Rp5.000 / orang (Retribusi kebersihan perkemahan)',
                'foto_utama' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Destinasi ekowisata unik berbalut barisan ribuan pohon cemara udang / pinus pantai yang rindang, menciptakan udara sejuk untuk perkemahan, piknik santai, dan gathering keluarga.',
                'deskripsi_paragraf' => [
                    'Pantai Lapakaka menyuguhkan fenomena alam yang istimewa di Desa Bojo, Kecamatan Mallusetasi. Berbeda dengan pantai tropis pada umumnya yang terpapar terik matahari, pesisir Lapakaka dilindungi oleh kanopi ribuan pohon cemara laut rindang yang menyerupai hutan pinus dataran tinggi.',
                    'Kesejukan udara di bawah kanopi cemara menjadikan pantai ini tempat idaman untuk menggelar tikar piknik keluarga, menggantung tempat tidur gantung (hammock), atau mengadakan kegiatan kemah kepanduan dan pramuka.',
                    'Garis pantainya yang landai dengan butiran pasir lembut membuat anak-anak leluasa berlari dan bermain bola pantai tanpa rasa khawatir. Gemerisik daun cemara yang tertiup angin laut memberikan efek relaksasi menenangkan bagi jiwa.'
                ],
                'daya_tarik' => [
                    'Ribuan pohon cemara laut/pinus pantai yang rindang dan estetik',
                    'Suhu udara teduh dan semilir angin pantai yang menyegarkan',
                    'Lokasi favorit mendirikan tenda kemah dan memasang hammock bersantai',
                    'Area berpasir landai yang aman untuk aktivitas outbound dan olahraga pantai',
                    'Spot foto estetik dengan lorong lorong pohon cemara yang simetris'
                ],
                'fasilitas' => [
                    'Bumi perkemahan (camping ground) berkapasitas ratusan peserta',
                    'Sewa hammock dan tikar piknik keluarga',
                    'Warung jajanan lokal, mie instan, kelapa muda, dan kopi tubruk',
                    'Toilet umum dan fasilitas MCK air bersih',
                    'Area parkir kendaraan di dekat pintu masuk kawasan hutan pinus',
                    'Tempat sampah terpilah untuk menjaga kelestarian lingkungan'
                ],
                'tips_berkunjung' => [
                    'Bawa hammock sendiri untuk menikmati sensasi bersantai di antara dua batang pohon cemara',
                    'Kenakan pakaian santai yang nyaman untuk beraktivitas di alam terbuka',
                    'Dilarang keras menyalakan api unggun sembarangan di dekat serasah daun pinus kering'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.0851,119.6243',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.0851,119.6243&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'kuliner-bojo',
                'slug' => 'kuliner-bojo',
                'nama' => 'Pusat Wisata Kuliner Pesisir & Muara Bojo',
                'kategori' => 'Wisata Kuliner Laut & Budaya Pesisir',
                'tagline' => 'Surga Olahan Hasil Laut Segar & Rumah Makan Apung Khas Bugis',
                'lokasi' => 'Muara Sungai Bojo, Desa Bojo Baru, Kec. Mallusetasi',
                'desa' => 'Desa Bojo Baru',
                'latitude' => -4.0980,
                'longitude' => 119.6258,
                'jam_operasional' => 'Setiap Hari, Pukul 09.00 – 23.00 WITA',
                'tiket_masuk' => 'Gratis (Harga makanan bervariasi sesuai pesanan menu)',
                'foto_utama' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Sentra wisata kuliner bahari di muara sungai Bojo yang tersohor dengan sajian ikan bakar bumbu parape, bandeng tanpa duri, cumi saus tiram, dan hidangan seafood segar berdampingan hutan mangrove.',
                'deskripsi_paragraf' => [
                    'Perjalanan ke Kecamatan Mallusetasi belumlah lengkap tanpa menyinggahi sentra kuliner pesisir di Bojo. Berlokasi di muara sungai Bojo yang tenang sebelum mengalir ke Selat Makassar, kawasan ini dipenuhi deretan rumah makan panggung dan terapung yang menyuguhkan masakan khas nelayan Bugis Barru.',
                    'Menu andalan yang tidak boleh dilewatkan adalah Ikan Bandeng Tanpa Duri Bakar khas Mallusetasi, Ikan Kakap Bumbu Parape, Udang Bakar Madu, serta Sup Kepala Ikan Kuah Kuning. Seluruh bahan makanan didatangkan langsung dari tambak rakyat dan perahu nelayan setempat setiap hari.',
                    'Menikmati santap siang atau malam di gazebo terapung sambil memandangi perahu-perahu nelayan yang bersandar di sela tanaman mangrove memberikan sensasi kuliner yang otentik dan berkesan bagi para pelancong.'
                ],
                'daya_tarik' => [
                    'Deretan rumah makan panggung terapung di atas muara sungai Bojo',
                    'Bahan baku ikan dan makanan laut segar hasil tangkapan hari itu juga',
                    'Resep bumbu tradisional parape, rica-rica, dan sambal mangga muda khas Bugis',
                    'Pemandangan ekosistem mangrove muara dan perahu nelayan tradisional',
                    'Spot santap keluarga yang luas, nyaman, dan ramah anak'
                ],
                'fasilitas' => [
                    'Pondok lesehan terapung di atas air dengan hembusan angin muara',
                    'Etalase ikan segar tempat pengunjung memilih sendiri ikan yang akan dibakar',
                    'Area parkir kendaraan luas tepat di pinggir jalur poros',
                    'Fasilitas mushola dan toilet bersih di setiap rumah makan',
                    'Kios penjualan oleh-oleh khas Barru (ikan asin, terasi bubuk, keripik ikan)'
                ],
                'tips_berkunjung' => [
                    'Datang saat jam makan siang (11.30 - 14.00) atau makan malam (18.30 - 21.00) untuk suasana paling meriah',
                    'Pilihlah tempat duduk di bagian tepi muara untuk mendapatkan pemandangan air dan angin sejuk',
                    'Cicipi sambal dabu-dabu dan sambal terasi khas pesisir Mallusetasi yang menggugah selera'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.0980,119.6258',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.0980,119.6258&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'pantai-laguna-cilellang',
                'slug' => 'pantai-laguna-cilellang',
                'nama' => 'Pantai Laguna Cilellang',
                'kategori' => 'Wisata Pantai & Pesisir Senja',
                'tagline' => 'Hamparan Pasir Putih Alami Berpadu Pemandangan Laguna Eksotis Cilellang',
                'lokasi' => 'Pesisir Dusun Cilellang, Desa Cilellang, Kec. Mallusetasi',
                'desa' => 'Desa Cilellang',
                'latitude' => -4.2120,
                'longitude' => 119.6190,
                'jam_operasional' => 'Buka Setiap Hari, Pukul 06.00 – 19.00 WITA',
                'tiket_masuk' => 'Rp5.000 / orang',
                'foto_utama' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Garis pantai berpasir putih bersih dengan formasi laguna tenang yang cocok untuk santai sore, memancing, dan menikmati panorama matahari terbenam Selat Makassar.',
                'deskripsi_paragraf' => [
                    'Pantai Laguna Cilellang merupakan surga tersembunyi di pesisir selatan Kecamatan Mallusetasi yang menawarkan pesona perairan tenang terlindung oleh pulau kecil di hadapannya.',
                    'Karakter pantainya yang landai dan bersih menjadikan destinasi ini favorit masyarakat sekitar dan pelancong untuk sekadar duduk menikmati angin sepoi-sepoi dan matahari terbenam.',
                    'Fasilitas gazebo tepi pantai dan deretan pohon peneduh menambah kenyamanan wisatawan keluarga yang datang berekreasi.'
                ],
                'daya_tarik' => [
                    'Perairan laguna dangkal dan tenang aman untuk bermain air',
                    'Pemandangan matahari terbenam langsung ke arah Selat Makassar',
                    'Hamparan pasir putih dan jejeran pohon kelapa pesisir',
                    'Spot memancing pinggir pantai yang tenang dan ramah'
                ],
                'fasilitas' => [
                    'Gazebo panggung peristirahatan keluarga',
                    'Warung makanan ringan dan kelapa muda',
                    'Area parkir kendaraan roda dua dan roda empat',
                    'Fasilitas toilet umum dan kamar bilas air tawar'
                ],
                'tips_berkunjung' => [
                    'Kunjungi saat sore hari menjelang maghrib untuk mendapatkan view sunset terindah',
                    'Jagalah kebersihan dengan selalu membuang sampah pada tempatnya'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.2120,119.6190',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.2120,119.6190&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'pantai-dermaga-palanro',
                'slug' => 'pantai-dermaga-palanro',
                'nama' => 'Dermaga & Pesisir Palanro',
                'kategori' => 'Wisata Pesisir & Budaya Maritim',
                'tagline' => 'Pusat Kehidupan Maritim & Siluet Kapal Nelayan Senja Ibu Kota Kecamatan',
                'lokasi' => 'Pesisir Lingkungan Palanro Barat, Kelurahan Palanro, Kec. Mallusetasi',
                'desa' => 'Kelurahan Palanro',
                'latitude' => -4.1834,
                'longitude' => 119.6235,
                'jam_operasional' => 'Buka 24 Jam Setiap Hari',
                'tiket_masuk' => 'Gratis (Retribusi parkir kendaraan Rp2.000 – Rp5.000)',
                'foto_utama' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Dermaga nelayan dan anjungan pesisir Palanro yang menjadi sentra berkumpul warga, fotografi siluet perahu nelayan, serta pasar ikan segar langsung dari perahu nelayan.',
                'deskripsi_paragraf' => [
                    'Dermaga Palanro berlokasi tepat di jantung pesisir Kelurahan Palanro, pusat pemerintahan Kecamatan Mallusetasi. Menghubungkan daratan dengan laut lepas, dermaga ini menjadi saksi denyut kehidupan masyarakat maritim lokal.',
                    'Di pagi hari, pengunjung dapat berburu aneka tangkapan laut segar berharga terjangkau langsung dari perahu nelayan tradisional yang baru merapat.',
                    'Saat senja tiba, jembatan dermaga beton ini berubah menjadi tempat favorit pemuda dan keluarga untuk berjalan santai menikmati jingga senja dan gemerlap lampu mercusuar.'
                ],
                'daya_tarik' => [
                    'Dermaga beton estetik menjorok ke perairan laut dalam',
                    'Aktivitas pasar ikan segar langsung dari nelayan tradisional',
                    'Pemandangan lepas pantai dengan siluet perahu nelayan yang eksotis',
                    'Spot favorit mancing malam dan jalan santai senja'
                ],
                'fasilitas' => [
                    'Penerangan lampu dermaga yang terang di malam hari',
                    'Deretan warung kopi dan jajanan khas Bugis',
                    'Area parkir kendaraan di dekat bibir dermaga',
                    'Dekat dengan fasilitas masjid dan pusat perbelanjaan Palanro'
                ],
                'tips_berkunjung' => [
                    'Datanglah pagi hari pukul 06.00 untuk membeli ikan segar langsung dari nelayan',
                    'Hati-hati saat melangkah di tepian dermaga ketika air pasang'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.1834,119.6235',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.1834,119.6235&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'air-terjun-waetuo-manuba',
                'slug' => 'air-terjun-waetuo-manuba',
                'nama' => 'Wisata Alam & Pemandian Waetuo Manuba',
                'kategori' => 'Ekowisata Alam & Pemandian Alami',
                'tagline' => 'Kesejukan Mata Air Alami & Gemericik Aliran Sungai di Kaki Perbukitan Manuba',
                'lokasi' => 'Dusun Manuba, Desa Manuba, Kec. Mallusetasi',
                'desa' => 'Desa Manuba',
                'latitude' => -4.1620,
                'longitude' => 119.6580,
                'jam_operasional' => 'Setiap Hari, Pukul 07.00 – 17.30 WITA',
                'tiket_masuk' => 'Rp5.000 / orang',
                'foto_utama' => 'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Destinasi ekowisata perbukitan dengan mata air jernih pegunungan, kolam pemandian alami yang menyegarkan, serta rimbunnya pepohonan tropis asri di Desa Manuba.',
                'deskripsi_paragraf' => [
                    'Bagi wisatawan yang menginginkan suasana sejuk berbeda dari pantai, Pemandian Alami Waetuo di Desa Manuba adalah pilihan terbaik. Berada di kawasan lembah perbukitan Mallusetasi, destinasi ini dialiri air jernih yang berasal dari sumber mata air alami pegunungan.',
                    'Udara yang segar dan gemericik air sungai yang mengalir di antara bebatuan kali memberikan nuansa ketenangan yang alami dan merelaksasi tubuh.',
                    'Kawasan ini juga menjadi lokasi favorit bagi penjelajah alam dan keluarga untuk piknik di bawah naungan pohon rindang.'
                ],
                'daya_tarik' => [
                    'Kolam pemandian alami dengan air pegunungan yang jernih dan segar',
                    'Suasana alam perbukitan yang hijau, asri, dan jauh dari kebisingan jalan poros',
                    'Aliran sungai bebatuan alami yang cocok untuk riam bermain anak-anak',
                    'Jalur tracking ringan melewati kebun buah dan pemukiman pedesaan'
                ],
                'fasilitas' => [
                    'Kamar ganti dan bilas air tawar alami',
                    'Gazebo peneduh dan pondok peristirahatan bambu',
                    'Warung minuman hangat, kopi seduh, dan makanan ringan',
                    'Tempat parkir kendaraan yang aman'
                ],
                'tips_berkunjung' => [
                    'Bawa pakaian renang ganti dan handuk',
                    'Gunakan alas kaki yang nyaman untuk berjalan di jalur bebatuan sungai'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.1620,119.6580',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.1620,119.6580&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'puncak-bukit-allepereng',
                'slug' => 'puncak-bukit-allepereng',
                'nama' => 'Puncak Bukit Allepereng Bojo',
                'kategori' => 'Wisata Alam & Panorama Ketinggian',
                'tagline' => 'Pesona Lanskap Spektakuler Garis Laut Selat Makassar dari Ketinggian Bukit',
                'lokasi' => 'Kawasan Perbukitan Bojo, Desa Bojo, Kec. Mallusetasi',
                'desa' => 'Desa Bojo',
                'latitude' => -4.0910,
                'longitude' => 119.6410,
                'jam_operasional' => 'Buka Setiap Hari, Pukul 05.30 – 18.00 WITA',
                'tiket_masuk' => 'Gratis / Donasi Sukarela Kebersihan',
                'foto_utama' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
                'galeri' => [
                    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?auto=format&fit=crop&w=1200&q=80',
                ],
                'ringkasan' => 'Spot pandang perbukitan dengan sudut pandang panorama 360 derajat menghadap hamparan laut Selat Makassar, tambak pesisir, dan gugusan pulau dari ketinggian.',
                'deskripsi_paragraf' => [
                    'Puncak Bukit Allepereng di wilayah Bojo menyajikan pengalaman berbeda bagi pencinta ketinggian dan fotografi lanskap. Dari titik puncak bukit ini, mata pengunjung dimanjakan oleh perpaduan lekukan garis pantai pesisir Barru bagian utara dan birunya laut Selat Makassar.',
                    'Waktu fajar menyingsing (sunrise) dan saat sore hari (sunset) menyuguhkan gradasi warna langit yang dramatis, menjadikannya primadona bagi komunitas pegiat foto dan pecinta alam bebas.',
                    'Hembusan angin bukit yang sejuk menjadikan tempat ini titik sempurna untuk melepaskan penat.'
                ],
                'daya_tarik' => [
                    'Gardu pandang lanskap 360 derajat perbukitan dan lautan',
                    'Spot terbaik menyaksikan matahari terbit (sunrise) dan tenggelam (sunset)',
                    'Sensasi hawa perbukitan yang sejuk dan menenangkan',
                    'Spot foto instagramable berlatar belakang cakrawala Selat Makassar'
                ],
                'fasilitas' => [
                    'Pondok gardu pandang sederhana',
                    'Area datar untuk camping / mendirikan tenda',
                    'Jalur akses pendakian ringan bagi pejalan kaki',
                    'Area parkir kendaraan di kaki bukit'
                ],
                'tips_berkunjung' => [
                    'Datanglah pagi pukul 05.45 untuk sunrise atau pukul 16.30 untuk sunset',
                    'Pastikan kondisi kendaraan prima saat menaiki tanjakan bukit'
                ],
                'google_maps_url' => 'https://maps.google.com/?q=-4.0910,119.6410',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.0910,119.6410&hl=id&z=15&output=embed'
            ]
        ];
    }

    /**
     * Mengambil seluruh data objek wisata (tersimpan di Profile atau file storage)
     */
    public static function getAll(): array
    {
        $profile = Profile::first();
        if ($profile && isset($profile->settings['tourism_destinations']) && is_array($profile->settings['tourism_destinations']) && !empty($profile->settings['tourism_destinations'])) {
            return $profile->settings['tourism_destinations'];
        }

        $jsonPath = storage_path('app/tourism_destinations.json');
        if (File::exists($jsonPath)) {
            $data = json_decode(File::get($jsonPath), true);
            if (is_array($data) && !empty($data)) {
                return $data;
            }
        }

        return self::getDefaultDestinations();
    }

    /**
     * Ambil satu objek wisata berdasarkan slug
     */
    public static function getBySlug(string $slug): ?array
    {
        $all = self::getAll();
        return collect($all)->firstWhere('slug', $slug);
    }

    /**
     * Simpan pembaruan data objek wisata
     */
    public static function saveAll(array $destinations): bool
    {
        $profile = Profile::first();
        if ($profile) {
            $settings = $profile->settings;
            $settings['tourism_destinations'] = $destinations;
            $profile->system_settings = $settings;
            $profile->save();
        }

        $jsonPath = storage_path('app/tourism_destinations.json');
        File::ensureDirectoryExists(dirname($jsonPath));
        File::put($jsonPath, json_encode($destinations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return true;
    }

    /**
     * Perbarui 1 objek wisata berdasarkan slug
     */
    public static function updateBySlug(string $slug, array $updatedData): bool
    {
        $destinations = self::getAll();
        $found = false;

        foreach ($destinations as $index => $item) {
            if ($item['slug'] === $slug) {
                // Jika ada perubahan nama dan slug baru dihasilkan
                if (isset($updatedData['slug']) && $updatedData['slug'] !== $slug) {
                    $updatedData['id'] = $updatedData['slug'];
                }

                $destinations[$index] = array_merge($item, $updatedData);
                $found = true;
                break;
            }
        }

        if ($found) {
            return self::saveAll($destinations);
        }

        return false;
    }

    /**
     * Tambahkan objek wisata baru (Create)
     */
    public static function create(array $data): array
    {
        $destinations = self::getAll();

        // Generate slug unik berdasarkan nama
        $baseSlug = \Illuminate\Support\Str::slug($data['nama'] ?? 'destinasi-wisata');
        $slug = $baseSlug;
        $counter = 2;

        $existingSlugs = collect($destinations)->pluck('slug')->all();
        while (in_array($slug, $existingSlugs)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $lat = $data['latitude'] ?? -4.1834;
        $lng = $data['longitude'] ?? 119.6272;

        $fotoUtama = !empty($data['foto_utama']) 
            ? $data['foto_utama'] 
            : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80';

        $galeri = !empty($data['galeri']) && is_array($data['galeri']) 
            ? array_values(array_filter($data['galeri'])) 
            : [$fotoUtama];

        $newDestination = [
            'id' => $slug,
            'slug' => $slug,
            'nama' => $data['nama'],
            'kategori' => $data['kategori'] ?? 'Wisata Alam & Pesisir',
            'tagline' => $data['tagline'] ?? ('Destinasi Wisata Pilihan di ' . ($data['desa'] ?? 'Kecamatan Mallusetasi')),
            'lokasi' => $data['lokasi'] ?? ($data['desa'] ?? 'Kecamatan Mallusetasi, Kab. Barru'),
            'desa' => $data['desa'] ?? 'Kecamatan Mallusetasi',
            'latitude' => (float)$lat,
            'longitude' => (float)$lng,
            'jam_operasional' => $data['jam_operasional'] ?? 'Setiap Hari, 08.00 – 18.00 WITA',
            'tiket_masuk' => $data['tiket_masuk'] ?? 'Gratis / Menyesuaikan',
            'foto_utama' => $fotoUtama,
            'galeri' => $galeri,
            'ringkasan' => $data['ringkasan'] ?? ('Objek wisata ' . $data['nama'] . ' di wilayah ' . ($data['desa'] ?? 'Mallusetasi') . '.'),
            'deskripsi_paragraf' => !empty($data['deskripsi_paragraf']) && is_array($data['deskripsi_paragraf'])
                ? array_values(array_filter(array_map('trim', $data['deskripsi_paragraf'])))
                : [
                    $data['nama'] . ' merupakan salah satu destinasi wisata di Kecamatan Mallusetasi, Kabupaten Barru.',
                    'Menawarkan suasana yang asri, nyaman, dan panorama alam khas pesisir yang ramah untuk kunjungan keluarga maupun wisatawan.'
                ],
            'daya_tarik' => !empty($data['daya_tarik']) && is_array($data['daya_tarik'])
                ? array_values(array_filter(array_map('trim', $data['daya_tarik'])))
                : [
                    'Pemandangan alam yang asri dan memanjakan mata',
                    'Spot foto menarik untuk dokumentasi kunjungan wisata',
                    'Suasana tenang cocok untuk relaksasi bersama keluarga'
                ],
            'fasilitas' => !empty($data['fasilitas']) && is_array($data['fasilitas'])
                ? array_values(array_filter(array_map('trim', $data['fasilitas'])))
                : [
                    'Area parkir kendaraan roda 2 dan roda 4',
                    'Fasilitas toilet / kamar mandi umum',
                    'Tempat istirahat dan gazebo'
                ],
            'tips_berkunjung' => !empty($data['tips_berkunjung']) && is_array($data['tips_berkunjung'])
                ? array_values(array_filter(array_map('trim', $data['tips_berkunjung'])))
                : [
                    'Waktu terbaik berkunjung adalah pagi atau sore hari untuk menikmati pemandangan terbaik',
                    'Jagalah selalu kebersihan lokasi wisata dengan tidak membuang sampah sembarangan'
                ],
            'google_maps_url' => $data['google_maps_url'] ?? "https://maps.google.com/?q={$lat},{$lng}",
            'embed_map_url' => $data['embed_map_url'] ?? "https://maps.google.com/maps?q={$lat},{$lng}&hl=id&z=15&output=embed",
        ];

        $destinations[] = $newDestination;
        self::saveAll($destinations);

        return $newDestination;
    }

    /**
     * Hapus 1 objek wisata berdasarkan slug (Delete)
     */
    public static function deleteBySlug(string $slug): bool
    {
        $destinations = self::getAll();
        $initialCount = count($destinations);

        $filtered = array_values(array_filter($destinations, function ($item) use ($slug) {
            return ($item['slug'] ?? '') !== $slug;
        }));

        if (count($filtered) < $initialCount) {
            return self::saveAll($filtered);
        }

        return false;
    }

    /**
     * Kembalikan ke pengaturan default
     */
    public static function resetToDefault(): bool
    {
        return self::saveAll(self::getDefaultDestinations());
    }
}
