# RESLVD Easy Backup – Sitenizi yedekleme ve geri yükleme

Güncellemeden önce WordPress dosyalarınızı ve veritabanınızı tek bir ZIP dosyasına kaydedin. ZIP dosyasını bilgisayarınıza kaydedin veya ayarlardan sunucuda bir klasör seçin.

[20 saniyelik tanıtımı izleyin](https://reslvd.com/reslvd-easy-backup/#tour-title)

## İlk kurulum

1. **RESLVD Easy Backup** eklentisini WordPress dizininden kurun veya **Eklentiler → Yeni eklenti ekle → Eklenti yükle** yoluyla `reslvd-easy-backup.2.1.1.zip` dosyasını yükleyin. Eklentiyi etkinleştirin.
2. **Easy Backup → Ayarlar** · **Yedekleme klasörünü otomatik seç**.
3. **Veritabanı tabloları** bölümünde genellikle **WordPress ön ekli olanlar** yeterlidir. **Tüm tablolar** seçeneği, aynı veritabanındaki diğer uygulamaların tablolarını da yedekler. Geri yüklemede bu tabloların da üzerine yazılır.
4. Bildirim almak için e-posta adresinizi kontrol edip bildirimleri açın. **Deneme e-postası gönder** ile ayarları kaydetmeden teslimatı sınayabilirsiniz.
5. **Ayarları kaydet** düğmesine tıklayın.

## ZIP dosyasını bilgisayara kaydet

**Easy Backup → Yedekler → ZIP dosyasını bilgisayara kaydet**. Dışa aktarma sırasında bu sekmeyi açık tutun. Şifrelenmemiş ZIP dosyasını güvenli bir yerde saklayın.

Doğrudan indirmek için HTTPS ve güncel bir tarayıcı kullanın. Bu tarayıcı geçici olarak 256 MiB’a kadar veri saklayabilir. Daha büyük yedekler için dosyalara doğrudan erişebilen bir tarayıcı kullanın.

## Yedek oluşturma

1. **Easy Backup → Yedekler** bölümünü açın. **Sitenizi yedekleyin** başlığı altında nelerin yedekleneceğini kontrol edin.
2. **Yedek oluştur** düğmesine tıklayın. Yedekleme bitene kadar sekmeyi açık tutun ve sitenizde değişiklik yapmayın.
3. **Yedeği indir** düğmesine tıklayın. Daha sonra **Son yedek → ZIP’i indir** yolunu kullanabilirsiniz.
4. Sunucu dışında güvenli bir yerde bir kopya saklayın. ZIP dosyası giriş bilgileri ve kişisel veriler içerebilir.

**Bağlantı mı kesildi?** Easy Backup ekranını yeniden açıp **Devam et** düğmesine tıklayın. Yazma işlemi yarıda kaldıysa yeni bir yedek başlatmanız gerekebilir.

**İptal** ile tamamlanmamış yedek silinir. **Sil** ile tamamlanan ZIP dosyası sunucudan kaldırılır. İndirdiğiniz kopyalar korunur.

## ZIP içeriği

- `site/`, `ABSPATH` altındaki tüm normal dosyaları ve boş klasörler dâhil tüm klasörleri içerir.
- `database.sql.gz`, seçili tabloların sıkıştırılmış SQL dökümüdür.
- `manifest.json` dosyasında site, zaman, WordPress sürümü, tablo kapsamı ve dosya sayısı bulunur.
- Yapılandırma dosyası `ABSPATH` dizininin bir üstünde bulunursa `external-config/wp-config.php` olarak eklenir.

## Siteyi elle geri yükleme

**Önce ayrı bir kurulumda deneyin.**

**Önce hedefteki dosyaları ve veritabanını yedekleyin.** İçe aktarırken `DROP TABLE IF EXISTS` komutuyla aynı adlı tablolar silinip yeniden oluşturulur. Daha yeni veriler kalıcı olarak kaybolabilir.

1. ZIP dosyasını açın. `manifest.json` içindeki siteyi, tarihi ve kapsamı kontrol edin.
2. `site/` içeriğini WordPress klasörüne kopyalayın. `wp-config.php` bir üst dizindeyse `external-config/wp-config.php` dosyasını oraya geri koyun.
3. `database.sql.gz` içindeki **tüm** gzip akışlarını açın. Boş bir çalışma klasöründe `gzip -dc database.sql.gz > database.sql` komutunu çalıştırın.
4. **Hedef veritabanını** kontrol edin. SQL dosyasını MySQL veya MariaDB istemcisiyle içe aktarın.
5. `wp-config.php` içindeki veritabanı erişim bilgilerini ve tablo ön ekini kontrol edin. Site adreslerini doğrulayın. Alan adı değişiyorsa serileştirilmiş verileri destekleyen bir arama ve değiştirme aracı kullanın.
6. WordPress’te oturum açın. Sayfaları, yazıları, görselleri ve temel işlevleri kontrol edin.

## Gereksinimler

- Tek siteli WordPress 6.4 veya üzeri, 64 bit PHP 7.4 veya üzeri ve `gzencode()` destekli zlib gerekir. Büyük arşivlerde ZIP64 kullanılır.
- **Yerel ZIP** — Özel ve yazılabilir bir klasör gerekir. Unix sunucusunda `0700` izinleri verilebilmelidir. Web sunucusundaki takma adların klasörü dışarıya açmadığından emin olun.
- Yönetici yetkisi (`manage_options`) gerekir. WordPress nonce değerleri isteklere ek koruma sağlar. **ZIP dosyasını bilgisayara kaydet** (`install_plugins`).
- Eklentiyi kaldırdığınızda yedek klasörü kalır. Klasörü silmeden önce sunucu dışında bir kopya saklayın.

## Teknik bilgiler

**Yerel ZIP** · **Disk alanı.** Sıkıştırılmamış site dosyaları, gzip biçimindeki SQL dökümü, geçici dosyalar ve önceki yedek için yer ayırın.

**Yerel ZIP** · **İlerleme.** Yedekleme Bash, `mysqldump` veya cron olmadan kısa adımlarla çalışır. Çalışma dosyaları özel klasörde kalır. Etkin işlemin kimliği dışa aktarılmaz.

**Tutarlılık.** Tablolar sırayla okunur. Bu sırada yeni siparişler verileri değiştirebilir. Gerekirse yazma işlemlerini durdurup sunucuda ayrı bir tutarlı yedek oluşturun. ZIP için CRC denetimi geri yüklemeyi doğrulamaz.

**E-posta.** `wp_mail()` iletiyi kabul etse bile teslimat garanti edilmez. Test iletisi gelmezse adresi, istenmeyen posta klasörünü ve SMTP ayarlarını kontrol edin.

## Destek

Yalnızca İngilizce ve Almanca destek verilir.

**Easy Backup → Destek** bölümünü açın veya [hello@reslvd.com](mailto:hello@reslvd.com) adresine yazın. Yanıtları **Taleplerim** bölümünde bulabilirsiniz.

Formu gönderdiğinizde sitenizin adresi, takma bir hesap kimliği ve talep ayrıntıları HTTPS üzerinden RESLVD’ye iletilir. RESLVD isteği siteniz üzerinden doğrular. Eklenti, WordPress ve PHP sürümleri ile zlib durumu isteğe bağlıdır. Yedekleme için destek bağlantısı gerekmez.

Yedekler ve günlükler eklenmez. Parola, günlük veya özel dosya göndermeyin. [Destek ve gizlilik](https://reslvd.com/support/)

## Easy Backup projesini destekleyin

**[Bana bir kahve ısmarlar mısınız? Belki iki?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Çok teşekkürler! ♥

## Lisans

GPL-2.0-or-later · [Lisans metni](../LICENSE.txt)

## Plugin Check eski klasör adını gösteriyor

Plugin Check `reslvd-manual-backup` adını bekliyorsa **Araçlar → Plugin Check** bölümünden mevcut kurulumu seçin. Doğru yol `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php` şeklindedir.

Eski sürümü devre dışı bırakıp güncel eklenti ZIP dosyasını kurun. Eski eklenti klasörünü silmeden önce yeni kurulumu kontrol edin. **Özel yedek klasörünüzü silmeyin.**

Eklentinin adı **RESLVD Easy Backup**, metin alanı ise `reslvd-easy-backup` şeklindedir. Dizin kısa adını WordPress.org inceleme ekibi belirler. ZIP dosyasının adını değiştirmek bunu etkilemez.
