# RESLVD Easy Backup: Yedekleme ve Yeniden Kurulum Rehberi

**Tek bir WordPress kurulumu için manuel yedeklemeler.** Hiçbir Bash komutu, `mysqldump` aracı, sunucu üzerinde bir cron işlemi, dışarıdan kayıt olma işlemi veya bulut tabanlı bir sistem gerekmiyor.

## Yükleme

[Yedekleme akışı ve ekran görüntülerini görün](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. WordPress'te, **Eklentiler → Yeni eklenti ekle → Eklenti yükle** seçeneğine tıklayıp `reslvd-easy-backup.2.0.1.zip` dosyasını seçin.
2. Eklentiyi etkinleştirin ve WordPress yönetim panelinin sol kenar çubuğunda üst sıralarda yer alan **Easy Backup** seçeneğine tıklayın.
3. Önerilen yedek klasörünü inceleyin. Bu klasör, **public web kökten dışarda** olmalı ve PHP tarafından yazılabilir olmalı. WordPress, klasörü otomatik olarak oluşturamazsa, uygun bir sunucu yolu girin ve **Ayarları kaydet** butonuna tıklayın.
4. Yalnızca WordPress ön ekine sahip tabloları mı yoksa veritabanındaki tüm tabloları mı dışa aktaracağınızı seçin. Bildirim adresini değiştirebilirsiniz. RESLVD Easy Backup varsayılan olarak WordPress yöneticisinin e-posta adresini kullanır. Bildirimleri Ayarlar bölümünden kapatabilirsiniz.
5. **Yedek oluştur** düğmesine tıklayın ve tarayıcı sekmesini açık tutun. İşlem tamamlandığında ZIP dosyasını indirin. Bağlantı kesilirse sayfayı yeniden açıp **Devam et** düğmesine tıklayın. Sunucu yazma işleminin yarıda kesildiğini algılarsa kısmi yedek silinir ve baştan başlamanız gerekir.

## Yedekleme içinde ne var?

- `site/`: Tüm düzenli dosyalar ve boş klasörler **`ABSPATH` içinde** (WordPress kurulum klasörü).
- `database.sql.gz` varsayılan olarak WordPress ön ekine sahip tabloların SQL dökümünü içerir. İsterseniz aynı veritabanındaki tüm temel tabloları da seçebilirsiniz.
- `external-config/wp-config.php`: WordPress yapı dosyasının `ABSPATH`'in bir üst klasöründe olduğu durumda, ek olarak dahil edilir.
- `manifest.json`: Site URL'si, oluşturulma zamanı, WordPress sürümü, tablo kapsamı ve dosya sayısı gibi temel bilgileri içerir.

**Önemli:** Düzenli olarak güncellenen web sitesi dosyaları, ekstra sıkıştırma işlemi yapılmadan saklanır. Böylece arşiv, kısa adımlarla yazılabilir. SQL dizesi ise gzip ile sıkıştırılmıştır ve teknik olarak birden fazla gzip dosyasından oluşur. Veritabanı çıktısını açmak için, gzip’in çalıştığı bir sistemde `gzip -dc database.sql.gz > database.sql` gibi bir komut kullanılabilir. `ABSPATH` dışındaki dış web sitesi dosyaları (tanımlanan `wp-config.php` dışında), arşivde yer almamaktadır.

## El ile yeniden kurulum

**Geri yüklemeyi önce bir test veya geliştirme ortamında deneyin.** 2.0.1 sürümünde geri yükleme düğmesi **yoktur**. Bu sürüm canlı sistemlerde doğrulanmamıştır.

1. ZIP dosyasını bilgisayarınızda açın ve `manifest.json` dosyasını okuyun. Arşivin doğru siteye ait olduğunu ve istediğiniz tabloları içerdiğini doğrulayın.
2. Değişiklik yapmadan önce hedef sitenin ve veritabanının ek bir yedeğini alın.
3. `site/` klasörünün içeriğini doğru WordPress kurulum dizinine geri kopyalayın. `wp-config.php` başlangıçta bu dizinin bir üst dizinindeyse `external-config/wp-config.php` dosyasını özgün konumuna geri kopyalayın. **Dosyayı otomatik olarak herkese açık web kök dizinine taşımayın.**
4. `database.sql.gz` dosyasını gzip uyumlu bir programla tamamen açın. Uygun bir istemciyle SQL dökümünü doğru MySQL veya MariaDB veritabanına aktarın. Döküm `DROP TABLE IF EXISTS` komutları içerir ve **kapsadığı tabloların üzerine yazar**. Canlı bir siteye aktarım, verilerin geri alınamayacak şekilde üzerine yazılmasına neden olabilir.
5. Veritabanı erişim bilgilerini, tablo ön ekini ve URL’leri kontrol edin. Farklı bir alan adına geri yüklerken serileştirilmiş verileri destekleyen bir bul ve değiştir aracı kullanın.

Çok adımlı yedekleme sırasında WordPress veritabanı değişebilir. Dışa aktarılan dosya **işlem tutarlılığı garantili bir veritabanı anlık görüntüsü değildir**. İşlem tutarlılığının kritik olduğu sitelerde bakım modunu etkinleştirin veya yazma işlemlerini durdurun ve ayrıca sunucunun tutarlı bir yedeğini harici bir konuma alın.

## Gereksinimler ve sınırlamalar

- WordPress 6.4+ ve PHP 7.4+.
- **64-bit PHP** gerekli çünkü büyük yedekler için ZIP64 desteği gereklidir.
- PHP uzantısı **zlib**, gzip ile kaydedilen veriler için kullanılabilir olmalıdır.
- Yerel bir yazılabilir klasör, **public web root dışına** ve yeterince boş depolama alanına sahip olmalıdır. Gerçek dosya izinleri ve ek web sunucu aliasları aracılığıyla erişim, sunucu ortamına göre değişir.
- **Sembolik bağlantılar desteklenmez.** Kurulum dizininde sembolik bağlantı bulunursa eksik bir yedeği başarılı olarak göstermemek için işlem durur.
- Veritabanı görünümleri henüz dışa aktarılamaz. Seçilen kapsamda bir görünüm varsa eklenti hata iletisi gösterir.
- Çok büyük veri alanları, çok büyük tablolar, proxy sınırları, düşük PHP belleği veya çok büyük dizin listeleri, chunk yapısı nedeniyle yedekleme başarısız olabilir.
- ZIP dosyası yazılırken CRC sağlama toplamları hesaplanır. Eklenti, geri yüklemeyi otomatik olarak **doğrulamaz**.
- 2.0.1 sürümünde otomatik yedekleme, bulut depolama, artışsal yedekleme, multisite yedekleme veya tek tıkla restore yoktur.
- Yedekleme, indirme ve silme işlemleri için yönetici izni (`manage_options`) gerekir. WordPress nonce'ları da kullanılır.
- Eklenti devre dışı bırakıldığında veya kaldırıldığında yedek klasörü sunucuda kalır. **Harici bir kopyanız yoksa yedekleri silmeyin.**

## Teknik notlar

- Eklenti, geçici dosyaları ve işlem durumunu yalnızca özel yedek klasöründe saklar. Yeni yedek ancak arşivin tamamı başarıyla yazıldıktan sonra kullanıma sunulur. Önceki yedek bundan sonra silinir.
- Arşiv verisi parçalara bölünerek yazılır. Ağ bağlantısı kesildiğinde devam eden görevler devam edebilir. Eklenti, tamamlanmamış bir yazma işlemi tespit edirse, kısmi yedekleme atlanır.
- Dış kullanım yaklaşık olarak sıkışmadan WordPress dosyalarının boyutu **plus** SQL yedek ve geçici arşiv verileri. ZIP arşivinde dosya yükleri sıkıştırılmamıştır, bu yüzden yeterli boş alan olmalı.
- Başarılı ve hata bildirimleri `wp_mail()` kullanılır. **Deneme e-postası gönder** butonunu kullanarak WordPress'in bir mesajı kabul etip etmediğini kontrol edin. Başarılı sonuç, e-posta kutusuna ulaşmayı garanti etmez; e-posta eksikse, güvenilir bir SMTP taşımacını yapılandırın ve spam filtresi kontrol edin.

## Özel destek

RESLVD yalnızca İngilizce ve Almanca destek sunar.

Yedekleme, destek bağlantısı olmadan yerel olarak çalışır. RESLVD'ye HTTPS üzerinden ulaşmak isterseniz, **Easy Backup → Destek**'e tıklayınız. Destek formunu göndermek, sitenizin URL'sini, anonim bir yönetici kimliğini ve istenen bilgileri RESLVD'e gönderir. Eklenti, yedekler veya log dosyalarını eklemeyi yapmaz. Şifreler veya diğer gizli bilgileri bir destek talepinde yapmamalısınız.

Sistem bilgilerinin dahil edilmesi isteğe bağlıdır. Cevapları okumak ve takip etmek için **Taleplerim**'i açın veya [hello@reslvd.com](mailto:hello@reslvd.com) adresine e-posta gönderin. Destek ve gizlilik hakkında bilgi için [Destek ve gizlilik](https://reslvd.com/support/) bağlantısını tıklayınız.

## Easy Backup projesine destek olun

**[Bana bir kahve ısmarlar mısınız? Belki iki?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Çok teşekkür ederim ♥

## Lisans

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check ve eklenti dizininin adı

Metin alanı `reslvd-easy-backup` olmasına rağmen Plugin Check `reslvd-manual-backup` bekliyorsa **Araçlar → Plugin Check** bölümünde yeni eklentiyi seçtiğinizi doğrulayın. Dosya `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php` konumunda olmalıdır. Eski eklentiyi devre dışı bırakın ve güncel ZIP dosyasını **Eklentiler → Yeni eklenti ekle → Eklenti yükle** yoluyla yükleyin. Yeni kurulumun çalıştığını doğruladıktan sonra eski eklentinin etkin olmayan klasörünü kaldırın. Özel yedek klasörünü asla silmeyin.

WordPress.org başvurularında inceleme ekibinin istenen `reslvd-easy-backup` kalıcı bağlantısını ataması gerekir. ZIP dosyası, WordPress.org üzerinde ayrılan kalıcı bağlantıyı değiştiremez. Eklenti adı **RESLVD Easy Backup**, metin alanı ise `reslvd-easy-backup` olarak kalır.
