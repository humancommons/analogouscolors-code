<?php
/** Real About and Contact pages, shared by the dynamic preview and static build. */
function infoCopy(string $lang): array
{
    $copy = [
        'en' => ['About', 'Contact', 'About Analogous Colors', 'Contact Analogous Colors',
            'Analogous Colors is a free color reference and palette tool for designers, developers and anyone choosing colors.',
            'Look up a color name or HEX code to see RGB, HSL, HSV, CMYK, OKLCH and WCAG contrast values. Explore analogous, complementary and triadic palettes, copy ready-to-use CSS, and preview text colors.',
            'Our color directory combines standard web color names with regional color names. Names that refer to the same HEX value share one page; names for visibly different shades remain separate. Color conversions are calculated in your browser.',
            'Every page on this site is generated from one 521-color dataset: contrast ratios, CMYK conversions and harmony sets are computed, not hand-written. If you find an incorrect color value, a broken link, or have a suggestion, please email us.',
            'Email', 'Send an email', 'For color corrections, broken links, language suggestions or general feedback, email contact@analogouscolors.com. Please include the page URL and the value you believe is incorrect.',
            'This mailbox is for website feedback. We cannot provide individual design support or guarantee a reply time.'],
        'es' => ['Acerca de', 'Contacto', 'Acerca de Analogous Colors', 'Contacta con Analogous Colors',
            'Analogous Colors es una referencia de color y una herramienta de paletas gratuita para diseñadores, desarrolladores y quienes eligen colores.',
            'Busca un nombre o código HEX para consultar RGB, HSL, HSV, CMYK, OKLCH y el contraste WCAG. Explora paletas análogas, complementarias y triádicas, copia CSS listo para usar y comprueba colores de texto.',
            'El directorio combina nombres de color web estándar con nombres regionales. Los nombres con el mismo valor HEX comparten una página; los tonos visiblemente diferentes permanecen separados. Las conversiones se calculan en tu navegador.',
            'Queremos que la información del color sea clara y práctica. Si detectas un valor incorrecto, un enlace roto o tienes una sugerencia, escríbenos.',
            'Correo electrónico', 'Enviar un correo', 'Para corregir colores, enlaces rotos, sugerencias de idiomas o comentarios generales, escribe a contact@analogouscolors.com. Incluye la URL de la página y el valor que consideres incorrecto.',
            'Este buzón está destinado a comentarios sobre el sitio web. No ofrecemos asistencia de diseño individual ni garantizamos un plazo de respuesta.'],
        'de' => ['Über uns', 'Kontakt', 'Über Analogous Colors', 'Analogous Colors kontaktieren',
            'Analogous Colors ist eine kostenlose Farbreferenz und ein Palette-Werkzeug für Designer, Entwickler und alle, die Farben auswählen.',
            'Suche nach einem Farbnamen oder HEX-Code, um RGB, HSL, HSV, CMYK, OKLCH und WCAG-Kontraste zu sehen. Entdecke analoge, komplementäre und triadische Paletten, kopiere fertiges CSS und prüfe Textfarben.',
            'Unser Farbverzeichnis verbindetStandard-Webfarbnamen mit regionalen Namen. Namen mit demselben HEX-Wert teilen eine Seite; sichtbar unterschiedliche Töne bleiben getrennt. Die Umrechnungen erfolgen im Browser.',
            'Wir möchten Farbinformationen klar und praktisch machen. Bei falschen Werten, defekten Links oder Verbesserungsvorschlägen schreib uns bitte.',
            'E-Mail', 'E-Mail senden', 'Bei Farbkorrekturen, defekten Links, Sprachvorschlägen oder allgemeinem Feedback schreib an contact@analogouscolors.com. Nenne bitte die Seiten-URL und den vermeintlich falschen Wert.',
            'Dieses Postfach ist für Feedback zur Website. Individuelle Designhilfe oder eine Antwortzeit können wir nicht anbieten.'],
        'fr' => ['À propos', 'Contact', 'À propos d’Analogous Colors', 'Contacter Analogous Colors',
            'Analogous Colors est une référence de couleurs et un outil de palettes gratuit pour les designers, développeurs et tous ceux qui choisissent des couleurs.',
            'Recherchez un nom ou un code HEX pour afficher les valeurs RGB, HSL, HSV, CMYK, OKLCH et le contraste WCAG. Explorez des palettes analogues, complémentaires et triadiques, copiez du CSS prêt à l’emploi et testez les couleurs de texte.',
            'Notre annuaire associe des noms de couleurs web standard et des noms régionaux. Les noms ayant la même valeur HEX partagent une page ; les teintes visiblement différentes restent séparées. Les conversions sont calculées dans votre navigateur.',
            'Nous voulons rendre les informations sur la couleur claires et pratiques. Signalez-nous toute valeur incorrecte, lien cassé ou suggestion.',
            'E-mail', 'Envoyer un e-mail', 'Pour une correction de couleur, un lien cassé, une suggestion de langue ou un commentaire, écrivez à contact@analogouscolors.com. Indiquez l’URL de la page et la valeur que vous jugez incorrecte.',
            'Cette adresse sert aux retours sur le site. Nous ne proposons pas d’assistance individuelle en design et ne garantissons pas de délai de réponse.'],
        'cn' => ['关于', '联系', '关于 Analogous Colors', '联系 Analogous Colors',
            'Analogous Colors 是面向设计师、开发者及所有需要选色人士的免费颜色资料与配色工具。',
            '搜索颜色名称或 HEX 色号，即可查看 RGB、HSL、HSV、CMYK、OKLCH 和 WCAG 对比度。探索类似色、互补色、三角配色，复制可直接使用的 CSS，并预览文字颜色。',
            '颜色目录结合标准网页颜色名称与地区颜色名称。HEX 相同的名称共用一页；肉眼有差异的色值保持独立。色值换算在浏览器中完成。',
            '我们希望颜色信息清晰实用。如果发现色值错误、链接失效或有改进建议，欢迎邮件联系。',
            '电子邮箱', '发送邮件', '如需报告色值错误、失效链接、语言建议或一般反馈，请发信至 contact@analogouscolors.com，并附上页面网址及你认为有误的数值。',
            '此邮箱仅用于网站反馈，不提供一对一设计支持，也无法保证回复时间。'],
        'tw' => ['關於', '聯絡', '關於 Analogous Colors', '聯絡 Analogous Colors',
            'Analogous Colors 是面向設計師、開發者及所有需要選色人士的免費色彩資料與配色工具。',
            '搜尋顏色名稱或 HEX 色碼，即可查看 RGB、HSL、HSV、CMYK、OKLCH 和 WCAG 對比度。探索類似色、互補色、三角配色，複製可直接使用的 CSS，並預覽文字顏色。',
            '色彩目錄結合標準網頁顏色名稱與地區顏色名稱。HEX 相同的名稱共用一頁；肉眼有差異的色值保持獨立。色值換算在瀏覽器中完成。',
            '我們希望色彩資訊清晰實用。如果發現色值錯誤、連結失效或有改善建議，歡迎來信聯絡。',
            '電子郵件', '寄送郵件', '如需回報色值錯誤、失效連結、語言建議或一般意見，請寄信至 contact@analogouscolors.com，並附上頁面網址及你認為有誤的數值。',
            '此信箱僅用於網站意見回饋，不提供一對一設計支援，也無法保證回覆時間。'],
        'jp' => ['このサイトについて', 'お問い合わせ', 'Analogous Colors について', 'Analogous Colors へのお問い合わせ',
            'Analogous Colors は、デザイナーや開発者、色選びをするすべての人のための無料の色彩リファレンス＆パレットツールです。',
            '色名または HEX コードを検索すると、RGB、HSL、HSV、CMYK、OKLCH、WCAG コントラストを確認できます。類似色、補色、三角配色を探し、CSS をコピーして文字色を試せます。',
            '標準的な Web 色名と地域の色名を収録しています。HEX が同じ名前は同じページにまとめ、見た目が異なる色は分けています。変換はブラウザ内で計算されます。',
            '色の情報を分かりやすく実用的にすることを目指しています。誤った色値、壊れたリンク、改善案がありましたらお知らせください。',
            'メール', 'メールを送信', '色値の修正、壊れたリンク、言語の提案、その他のフィードバックは contact@analogouscolors.com までお送りください。ページ URL と、誤りと思われる値を記載してください。',
            'このメールアドレスはウェブサイトのフィードバック用です。個別のデザイン支援や返信期限の保証はできません。'],
        'kr' => ['사이트 소개', '문의하기', 'Analogous Colors 소개', 'Analogous Colors 문의',
            'Analogous Colors는 디자이너, 개발자 및 색상을 선택하는 모든 사람을 위한 무료 색상 reference 및 팔레트 도구입니다.',
            '색상 이름이나 HEX 코드를 검색해 RGB, HSL, HSV, CMYK, OKLCH 및 WCAG 대비 값을 확인하세요. 유사색, 보색, 삼각配色을 살펴보고 CSS를 복사하며 글자색을 시험할 수 있습니다.',
            '표준 웹 색상 이름과 지역 색상 이름을 함께 제공합니다. HEX가 같은 이름은 한 페이지로 모으고 눈에 띄게 다른 색조는 따로 둡니다. 변환은 브라우저에서 계산됩니다.',
            '색상 정보를 명확하고 실용적으로 만들려고 합니다. 잘못된 값, 깨진 링크, 제안이 있으면 알려 주세요.',
            '이메일', '이메일 보내기', '색상 수정, 깨진 링크, 언어 제안 또는 일반 의견은 contact@analogouscolors.com으로 보내 주세요. 페이지 URL과 잘못되었다고 생각하는 값을 함께 적어 주세요.',
            '이 주소는 웹사이트 피드백용입니다. 개별 디자인 지원이나 답장 기한은 보장하지 않습니다.'],
        'pt' => ['Sobre', 'Contato', 'Sobre o Analogous Colors', 'Fale com o Analogous Colors',
            'O Analogous Colors é uma referência de cores e uma ferramenta de paletas gratuita para designers, desenvolvedores e quem escolhe cores.',
            'Busque um nome ou código HEX para ver RGB, HSL, HSV, CMYK, OKLCH e contraste WCAG. Explore paletas análogas, complementares e triádicas, copie CSS pronto para usar e teste cores de texto.',
            'O diretório combina nomes padrão de cores da web com nomes regionais. Nomes com o mesmo HEX compartilham uma página; tons visivelmente diferentes ficam separados. As conversões são feitas no navegador.',
            'Queremos tornar as informações de cor claras e práticas. Envie um e-mail se encontrar um valor incorreto, link quebrado ou tiver uma sugestão.',
            'E-mail', 'Enviar e-mail', 'Para corrigir cores, links quebrados, sugerir idiomas ou enviar comentários gerais, escreva para contact@analogouscolors.com. Inclua a URL da página e o valor que considera incorreto.',
            'Esta caixa de entrada é para feedback sobre o site. Não oferecemos suporte individual de design nem garantimos prazo de resposta.'],
        'ru' => ['О сайте', 'Контакты', 'Об Analogous Colors', 'Связаться с Analogous Colors',
            'Analogous Colors — бесплатный справочник цветов и инструмент палитр для дизайнеров, разработчиков и всех, кто выбирает цвета.',
            'Найдите название цвета или HEX-код, чтобы увидеть RGB, HSL, HSV, CMYK, OKLCH и контраст WCAG. Исследуйте аналогичные, дополнительные и триадные палитры, копируйте CSS и проверяйте цвет текста.',
            'Каталог объединяет стандартные веб-названия и региональные названия цветов. Названия с одинаковым HEX находятся на одной странице; заметно разные оттенки разделены. Преобразования выполняются в браузере.',
            'Мы стремимся сделать сведения о цветах понятными и практичными. Сообщите об ошибках, неработающих ссылках или предложениях.',
            'Эл. почта', 'Написать', 'Об ошибках в цветах, неработающих ссылках, языковых предложениях или других замечаниях пишите на contact@analogouscolors.com. Укажите URL страницы и значение, которое считаете неверным.',
            'Этот адрес предназначен для обратной связи по сайту. Индивидуальная помощь в дизайне и срок ответа не гарантируются.'],
        'it' => ['Chi siamo', 'Contatti', 'Informazioni su Analogous Colors', 'Contatta Analogous Colors',
            'Analogous Colors è un riferimento gratuito sui colori e uno strumento per creare palette per designer, sviluppatori e chiunque scelga colori.',
            'Cerca un nome o un codice HEX per vedere RGB, HSL, HSV, CMYK, OKLCH e contrasto WCAG. Esplora palette analoghe, complementari e triadiche, copia CSS pronto all’uso e prova i colori del testo.',
            'Il catalogo unisce nomi di colori web standard e nomi regionali. I nomi con lo stesso HEX condividono una pagina; le tonalità visibilmente diverse restano separate. Le conversioni avvengono nel browser.',
            'Vogliamo rendere le informazioni sul colore chiare e pratiche. Segnala valori errati, link non funzionanti o suggerimenti.',
            'Email', 'Invia un’email', 'Per correzioni, link non funzionanti, suggerimenti sulle lingue o commenti generali, scrivi a contact@analogouscolors.com. Includi l’URL della pagina e il valore che ritieni errato.',
            'Questa casella serve per i feedback sul sito. Non offriamo assistenza di design individuale né garantiamo tempi di risposta.'],
        'id' => ['Tentang', 'Kontak', 'Tentang Analogous Colors', 'Hubungi Analogous Colors',
            'Analogous Colors adalah referensi warna dan alat palet gratis untuk desainer, pengembang, dan siapa pun yang memilih warna.',
            'Cari nama warna atau kode HEX untuk melihat RGB, HSL, HSV, CMYK, OKLCH, dan kontras WCAG. Jelajahi palet analog, komplementer, dan triadik, salin CSS siap pakai, dan coba warna teks.',
            'Direktori menggabungkan nama warna web standar dengan nama daerah. Nama dengan HEX yang sama berbagi satu halaman; rona yang terlihat berbeda tetap terpisah. Konversi dihitung di browser.',
            'Kami ingin informasi warna jelas dan praktis. Kirim email jika menemukan nilai yang salah, tautan rusak, atau memiliki saran.',
            'Email', 'Kirim email', 'Untuk koreksi warna, tautan rusak, saran bahasa, atau masukan umum, hubungi contact@analogouscolors.com. Sertakan URL halaman dan nilai yang menurut Anda salah.',
            'Kotak masuk ini hanya untuk masukan situs web. Kami tidak memberikan bantuan desain individual atau menjamin waktu balasan.'],
        'nl' => ['Over ons', 'Contact', 'Over Analogous Colors', 'Neem contact op met Analogous Colors',
            'Analogous Colors is een gratis kleurreferentie en palettool voor ontwerpers, ontwikkelaars en iedereen die kleuren kiest.',
            'Zoek een kleurnaam of HEX-code om RGB, HSL, HSV, CMYK, OKLCH en WCAG-contrast te bekijken. Verken analoge, complementaire en triadische paletten, kopieer kant-en-klare CSS en probeer tekstkleuren.',
            'Onze directory combineert standaard webkleurnamen met regionale namen. Namen met dezelfde HEX-waarde delen één pagina; zichtbaar verschillende tinten blijven apart. Conversies worden in je browser berekend.',
            'We willen kleurinformatie duidelijk en praktisch maken. Mail ons bij een onjuiste waarde, kapotte link of suggestie.',
            'E-mail', 'E-mail versturen', 'Stuur kleurcorrecties, kapotte links, taalsuggesties of algemene feedback naar contact@analogouscolors.com. Vermeld de pagina-URL en de waarde die je onjuist vindt.',
            'Dit postvak is voor feedback over de website. We bieden geen individuele ontwerp ondersteuning en garanderen geen antwoordtijd.'],
        'pl' => ['O stronie', 'Kontakt', 'O Analogous Colors', 'Skontaktuj się z Analogous Colors',
            'Analogous Colors to darmowy słownik kolorów i narzędzie do palet dla projektantów, programistów i wszystkich, którzy wybierają kolory.',
            'Wyszukaj nazwę lub kod HEX, aby zobaczyć RGB, HSL, HSV, CMYK, OKLCH i kontrast WCAG. Odkrywaj palety analogiczne, dopełniające i triadyczne, kopiuj gotowy CSS i sprawdzaj kolory tekstu.',
            'Katalog łączy standardowe nazwy kolorów internetowych z nazwami regionalnymi. Nazwy z tym samym HEX-em mają wspólną stronę; widocznie różne odcienie pozostają osobne. Konwersje oblicza przeglądarka.',
            'Chcemy, aby informacje o kolorach były jasne i praktyczne. Napisz, jeśli znajdziesz błędną wartość, niedziałający link lub masz propozycję.',
            'E-mail', 'Wyślij e-mail', 'O poprawki kolorów, niedziałające linki, propozycje języków i ogólną opinię pisz na contact@analogouscolors.com. Podaj adres strony i wartość, która wydaje się błędna.',
            'Ta skrzynka służy do opinii o stronie. Nie zapewniamy indywidualnej pomocy projektowej ani gwarancji terminu odpowiedzi.'],
        'tr' => ['Hakkında', 'İletişim', 'Analogous Colors hakkında', 'Analogous Colors ile iletişime geçin',
            'Analogous Colors; tasarımcılar, geliştiriciler ve renk seçen herkes için ücretsiz bir renk rehberi ve palet aracıdır.',
            'RGB, HSL, HSV, CMYK, OKLCH ve WCAG kontrastını görmek için bir renk adı veya HEX kodu arayın. Analog, tamamlayıcı ve üçlü paletleri keşfedin, hazır CSS’yi kopyalayın ve metin renklerini deneyin.',
            'Dizini standart web renkleri ile bölgesel renk adlarını birleştirir. Aynı HEX değerine sahip adlar tek sayfada bulunur; görünür biçimde farklı tonlar ayrı kalır. Dönüşümler tarayıcıda hesaplanır.',
            'Renk bilgisini anlaşılır ve kullanışlı yapmayı amaçlıyoruz. Yanlış değer, çalışmayan bağlantı veya öneriniz varsa bize yazın.',
            'E-posta', 'E-posta gönder', 'Renk düzeltmeleri, çalışmayan bağlantılar, dil önerileri veya genel geri bildirim için contact@analogouscolors.com adresine yazın. Sayfa URL’sini ve yanlış olduğunu düşündüğünüz değeri ekleyin.',
            'Bu adres yalnızca site geri bildirimi içindir. Bireysel tasarım desteği veya yanıt süresi garanti etmiyoruz.'],
        'cs' => ['O nás', 'Kontakt', 'O projektu Analogous Colors', 'Kontaktujte Analogous Colors',
            'Analogous Colors je bezplatný přehled barev a nástroj pro palety určený designérům, vývojářům a všem, kdo barvy vybírají.',
            'Vyhledejte název barvy nebo HEX kód a zobrazte RGB, HSL, HSV, CMYK, OKLCH a kontrast WCAG. Prozkoumejte analogické, doplňkové a trojúhelníkové palety, zkopírujte hotové CSS a vyzkoušejte barvy textu.',
            'Katalog spojuje standardní webové názvy barev s regionálními názvy. Názvy se stejným HEX sdílejí stránku; viditelně odlišné odstíny zůstávají oddělené. Převody počítá prohlížeč.',
            'Chceme, aby informace o barvách byly srozumitelné a praktické. Napište nám při chybné hodnotě, rozbitém odkazu nebo návrhu.',
            'E-mail', 'Odeslat e-mail', 'Opravy barev, rozbité odkazy, jazykové návrhy a obecné připomínky posílejte na contact@analogouscolors.com. Uveďte URL stránky a hodnotu, která je podle vás chybná.',
            'Tato schránka slouží ke zpětné vazbě k webu. Individuální poradenství v designu a doba odpovědi nejsou zaručeny.'],
        'ar' => ['من نحن', 'اتصل بنا', 'حول Analogous Colors', 'تواصل مع Analogous Colors',
            'Analogous Colors مرجع مجاني للألوان وأداة لإنشاء لوحات ألوان للمصممين والمطورين وكل من يختار الألوان.',
            'ابحث عن اسم لون أو رمز HEX لعرض RGB وHSL وHSV وCMYK وOKLCH وتباين WCAG. استكشف لوحات الألوان المتشابهة والمتكاملة والثلاثية، وانسخ CSS الجاهز وجرّب ألوان النص.',
            'يجمع الدليل بين أسماء ألوان الويب القياسية والأسماء الإقليمية. تشترك الأسماء ذات قيمة HEX نفسها في صفحة واحدة، بينما تبقى الدرجات المختلفة بوضوح منفصلة. يجري التحويل داخل المتصفح.',
            'نهدف إلى جعل معلومات الألوان واضحة وعملية. راسلنا عند العثور على قيمة خاطئة أو رابط معطل أو لديك اقتراح.',
            'البريد الإلكتروني', 'إرسال بريد', 'لتصحيح الألوان أو الإبلاغ عن روابط معطلة أو اقتراح لغات أو تقديم ملاحظات عامة، راسل contact@analogouscolors.com. أرفق عنوان الصفحة والقيمة التي تعتقد أنها غير صحيحة.',
            'هذا البريد مخصص لملاحظات الموقع. لا نقدم دعماً تصميمياً فردياً ولا نضمن مدة الرد.'],
        'hi' => ['हमारे बारे में', 'संपर्क', 'Analogous Colors के बारे में', 'Analogous Colors से संपर्क करें',
            'Analogous Colors डिज़ाइनरों, डेवलपर्स और रंग चुनने वाले सभी के लिए मुफ़्त रंग संदर्भ और पैलेट टूल है।',
            'RGB, HSL, HSV, CMYK, OKLCH और WCAG कंट्रास्ट देखने के लिए रंग का नाम या HEX कोड खोजें। समरूप, पूरक और त्रिकोणीय पैलेट देखें, तैयार CSS कॉपी करें और टेक्स्ट का रंग आज़माएँ।',
            'निर्देशिका मानक वेब रंगों के नाम और क्षेत्रीय नामों को जोड़ती है। समान HEX वाले नाम एक पेज साझा करते हैं; स्पष्ट रूप से अलग छायाएँ अलग रहती हैं। रूपांतरण ब्राउज़र में होते हैं।',
            'हम रंग की जानकारी को स्पष्ट और उपयोगी बनाना चाहते हैं। गलत मान, टूटा लिंक या सुझाव हो तो हमें ईमेल करें।',
            'ईमेल', 'ईमेल भेजें', 'रंग सुधार, टूटे लिंक, भाषा सुझाव या सामान्य प्रतिक्रिया के लिए contact@analogouscolors.com पर लिखें। पेज का URL और गलत समझा गया मान शामिल करें।',
            'यह मेलबॉक्स केवल वेबसाइट के प्रतिक्रिया के लिए है। व्यक्तिगत डिज़ाइन सहायता या उत्तर का समय गारंटी नहीं है।'],
        'vi' => ['Giới thiệu', 'Liên hệ', 'Giới thiệu Analogous Colors', 'Liên hệ Analogous Colors',
            'Analogous Colors là tài liệu tham khảo màu sắc và công cụ tạo bảng màu miễn phí cho nhà thiết kế, nhà phát triển và bất kỳ ai chọn màu.',
            'Tra tên màu hoặc mã HEX để xem RGB, HSL, HSV, CMYK, OKLCH và độ tương phản WCAG. Khám phá bảng màu tương đồng, bổ sung và tam giác, sao chép CSS sẵn dùng và thử màu chữ.',
            'Danh mục kết hợp tên màu web chuẩn với tên màu khu vực. Các tên có cùng HEX dùng chung một trang; các sắc thái khác biệt rõ rệt vẫn riêng. Phép chuyển đổi được tính trong trình duyệt.',
            'Chúng tôi muốn thông tin màu rõ ràng và thiết thực. Hãy email nếu thấy giá trị sai, liên kết hỏng hoặc có đề xuất.',
            'Email', 'Gửi email', 'Để sửa màu, báo liên kết hỏng, đề xuất ngôn ngữ hoặc góp ý chung, hãy liên hệ contact@analogouscolors.com. Kèm URL trang và giá trị bạn cho là sai.',
            'Hộp thư này chỉ dùng cho phản hồi về website. Chúng tôi không hỗ trợ thiết kế cá nhân hay bảo đảm thời gian phản hồi.'],
        'fa' => ['درباره ما', 'تماس با ما', 'درباره Analogous Colors', 'تماس با Analogous Colors',
            'Analogous Colors یک مرجع رایگان رنگ و ابزار ساخت پالت برای طراحان، توسعه‌دهندگان و هر کسی است که رنگ انتخاب می‌کند.',
            'نام رنگ یا کد HEX را جست‌وجو کنید تا RGB، HSL، HSV، CMYK، OKLCH و کنتراست WCAG را ببینید. پالت‌های مشابه، مکمل و مثلثی را بررسی کنید، CSS آماده را کپی کنید و رنگ متن را امتحان کنید.',
            'فهرست، نام‌های استاندارد رنگ وب و نام‌های منطقه‌ای را ترکیب می‌کند. نام‌هایی با HEX یکسان در یک صفحه قرار می‌گیرند؛ سایه‌های متفاوت جدا می‌مانند. تبدیل‌ها در مرورگر انجام می‌شود.',
            'می‌خواهیم اطلاعات رنگ روشن و کاربردی باشد. اگر مقدار اشتباه، پیوند خراب یا پیشنهادی دارید، ایمیل بزنید.',
            'ایمیل', 'ارسال ایمیل', 'برای اصلاح رنگ، پیوند خراب، پیشنهاد زبان یا بازخورد عمومی به contact@analogouscolors.com بنویسید. URL صفحه و مقدار اشتباه را ذکر کنید.',
            'این صندوق ایمیل فقط برای بازخورد وب‌سایت است. پشتیبانی طراحی فردی یا زمان پاسخ‌گویی تضمین نمی‌شود.'],
        'uk' => ['Про сайт', 'Контакти', 'Про Analogous Colors', 'Зв’язатися з Analogous Colors',
            'Analogous Colors — безкоштовний довідник кольорів та інструмент палітр для дизайнерів, розробників і всіх, хто обирає кольори.',
            'Знайдіть назву кольору або HEX-код, щоб побачити RGB, HSL, HSV, CMYK, OKLCH і контраст WCAG. Досліджуйте аналогові, доповнювальні та тріадні палітри, копіюйте CSS і перевіряйте колір тексту.',
            'Каталог поєднує стандартні вебназви та регіональні назви кольорів. Назви з однаковим HEX мають спільну сторінку; помітно різні відтінки залишаються окремо. Перетворення виконує браузер.',
            'Ми хочемо зробити інформацію про кольори зрозумілою та практичною. Напишіть про помилкові значення, непрацюючі посилання чи пропозиції.',
            'Ел. пошта', 'Написати', 'Про виправлення кольорів, непрацюючі посилання, мовні пропозиції та загальні відгуки пишіть на contact@analogouscolors.com. Додайте URL сторінки та значення, яке вважаєте неправильним.',
            'Ця скринька призначена для відгуків про сайт. Індивідуальна допомога в дизайні та термін відповіді не гарантуються.'],
        'th' => ['เกี่ยวกับเรา', 'ติดต่อเรา', 'เกี่ยวกับ Analogous Colors', 'ติดต่อ Analogous Colors',
            'Analogous Colors เป็นข้อมูลอ้างอิงสีและเครื่องมือสร้างชุดสีฟรีสำหรับนักออกแบบ ผู้พัฒนา และทุกคนที่เลือกสี',
            'ค้นหาชื่อสีหรือรหัส HEX เพื่อดู RGB, HSL, HSV, CMYK, OKLCH และความต่างของ WCAG สำรวจชุดสีคล้ายกัน เสริม และสามสี คัดลอก CSS ที่ใช้ได้ทันที และทดลองสีข้อความ',
            'ไดเรกทอรีรวมชื่อสีเว็บมาตรฐานกับชื่อสีในภูมิภาค ชื่อที่มี HEX เดียวกันจะอยู่หน้าเดียวกัน แต่สีที่ต่างกันชัดเจนยังแยกอยู่ การแปลงคำนวณในเบราว์เซอร์',
            'เราต้องการให้ข้อมูลสีชัดเจนและใช้งานได้จริง หากพบค่าผิด ลิงก์เสีย หรือมีข้อเสนอแนะ กรุณาส่งอีเมล',
            'อีเมล', 'ส่งอีเมล', 'เพื่อแก้ไขสี แจ้งลิงก์เสีย เสนอภาษา หรือแสดงความเห็นทั่วไป โปรดติดต่อ contact@analogouscolors.com พร้อม URL ของหน้าและค่าที่คิดว่าผิด',
            'กล่องจดหมายนี้ใช้สำหรับคำติชมเว็บไซต์เท่านั้น เราไม่ให้การช่วยเหลือออกแบบรายบุคคลและไม่รับประกันเวลาตอบกลับ'],
        'bn' => ['আমাদের সম্পর্কে', 'যোগাযোগ', 'Analogous Colors সম্পর্কে', 'Analogous Colors-এর সঙ্গে যোগাযোগ',
            'Analogous Colors ডিজাইনার, ডেভেলপার এবং রং বাছাই করা সবাই জন্য বিনামূল্যের একটি রঙের রেফারেন্স ও প্যালেট টুল।',
            'RGB, HSL, HSV, CMYK, OKLCH এবং WCAG কনট্রাস্ট দেখতে রঙের নাম বা HEX কোড খুঁজুন। সদৃশ, সম্পূরক ও ত্রিকোণীয় প্যালেট দেখুন, প্রস্তুত CSS কপি করুন এবং লেখার রং পরীক্ষা করুন।',
            'তালিকায় মান্য ওয়েব রঙের নাম ও আঞ্চলিক নাম একসঙ্গে রাখা হয়েছে। একই HEX-এর নাম এক পৃষ্ঠায় থাকে; স্পষ্টভাবে আলাদা শেড আলাদা থাকে। রূপান্তর ব্রাউজারে হয়।',
            'আমরা রঙের তথ্য স্পষ্ট ও কার্যকর করতে চাই। ভুল মান, ভাঙা লিঙ্ক বা পরামর্শ থাকলে ইমেইল করুন।',
            'ইমেইল', 'ইমেইল পাঠান', 'রঙ সংশোধন, ভাঙা লিঙ্ক, ভাষার পরামর্শ বা সাধারণ মতামতের জন্য contact@analogouscolors.com-এ লিখুন। পৃষ্ঠার URL এবং ভুল হওয়া মান দিন।',
            'এই ইমেইল শুধু ওয়েবসাইটের মতামতের জন্য। আলাদা ডিজাইন সহায়তা বা উত্তরের সময় নিশ্চিত করা হয় না।'],
        'ms' => ['Tentang kami', 'Hubungi kami', 'Tentang Analogous Colors', 'Hubungi Analogous Colors',
            'Analogous Colors ialah rujukan warna dan alat palet percuma untuk pereka, pembangun dan sesiapa sahaja yang memilih warna.',
            'Cari nama warna atau kod HEX untuk melihat RGB, HSL, HSV, CMYK, OKLCH dan kontras WCAG. Terokai palet analog, pelengkap dan triadi, salin CSS sedia digunakan dan cuba warna teks.',
            'Direktori menggabungkan nama warna web standard dengan nama serantau. Nama dengan HEX yang sama berkongsi satu halaman; bayangan yang jelas berbeza kekal berasingan. Penukaran dikira dalam pelayar.',
            'Kami mahu maklumat warna jelas dan praktikal. E-mel kami jika menemui nilai salah, pautan rosak atau mempunyai cadangan.',
            'E-mel', 'Hantar e-mel', 'Untuk pembetulan warna, pautan rosak, cadangan bahasa atau maklum balas am, hubungi contact@analogouscolors.com. Sertakan URL halaman dan nilai yang difikirkan salah.',
            'Peti mel ini hanya untuk maklum balas laman web. Kami tidak menyediakan sokongan reka bentuk individu atau menjamin masa balasan.'],
    ];
    return $copy[$lang] ?? $copy['en'];
}

function pageAbout(string $lang): string
{
    $c = infoCopy($lang);
    $zh = in_array($lang, ['cn', 'tw'], true);
    $isTw = $lang === 'tw'; // M421：tw 面不再吃简体 bio/标签（同页单体系）
    $authorBlock = SITE_AUTHOR_NAME !== ''
        ? '<h2 id="author">' . ($isTw ? '關於作者' : ($zh ? '关于作者' : 'About the author')) . '</h2>'
            . '<p>' . h($isTw ? SITE_AUTHOR_BIO_TW : ($zh ? SITE_AUTHOR_BIO_ZH : SITE_AUTHOR_BIO_EN)) . '</p>'
            . '<p style="font-size:.85rem"><span data-name-seal="1">' . ($zh ? '署名：' : 'Signed: ') . h(SITE_AUTHOR_NAME)
            . ($isTw && defined('SITE_AUTHOR_NAME_TW') ? ' · ' . h(SITE_AUTHOR_NAME_TW) : (($zh && defined('SITE_AUTHOR_NAME_ZH')) ? ' · ' . h(SITE_AUTHOR_NAME_ZH) : ''))
            . ' · ' . h(SITE_AUTHOR_JOB) . '</span></p>'
        : '';
    $body = '<h1>' . h($c[2]) . '</h1><p class="lead">' . h($c[4]) . '</p>'
        . '<p>' . h($c[5]) . '</p><h2>' . h(T($lang, 'nav_colors')) . '</h2><p>' . h($c[6]) . '</p>'
        . '<h2>' . h($c[0]) . '</h2><p>' . h($c[7]) . '</p>'
        . $authorBlock
        . '<p><a href="' . h(pageUrl($lang, 'contact/')) . '">' . h($c[9]) . '</a></p>';
    return devShell($lang, $c[2] . ' — Analogous Colors', $c[4], $body, 'about/');
}

function pageContact(string $lang): string
{
    $c = infoCopy($lang);
    $body = '<h1>' . h($c[3]) . '</h1><p class="lead">' . h($c[10]) . '</p>'
        . '<h2>' . h($c[8]) . '</h2><p><a class="btn" href="mailto:contact@analogouscolors.com">contact@analogouscolors.com</a></p>'
        . '<p>' . h($c[11]) . '</p>';
    return devShell($lang, $c[3] . ' — Analogous Colors', $c[10], $body, 'contact/');
}

/**
 * Localized /privacy/ policy for all 24 languages.
 * R1b/R2（老板 12-23 21:4x 批准全站开广告，推翻 2026-12-20"纯免"令语境）：广告节现由
 * database/privacy-ads-disclosure.php 单源覆盖为 AdSense 披露口径；表内旧"无广告"句保留
 * 仅作回落底（不该被命中）。EEA 同意面无自建 CMP——Google 自动在其投放面兜 EEA consent
 * 弹窗（无他家 CMP 时官方行为），上线日 live 抽查一条已列部署清单（风险账在册）。
 * Fields: 0 nav, 1 title, 2 lead, 3/4..11/12 section heading + body, 13 updated.
 */
function privacyCopy(string $lang): array
{
    $copy = [
        'en' => ["Privacy", "Privacy Policy", "Analogous Colors is a static reference site. This page explains what data is involved when you visit it.",
            "No accounts or forms", "The site has no login, no user accounts, no forms and no database at runtime. Color conversions and search run in your browser; we do not ask you to submit personal information. Convenience features that remember something (the Recently used strip, saved palettes, your elder-mode and simulator choices) keep that data only in your own browser's localStorage — nothing is uploaded, and clearing site data erases it completely.",
            "Advertising and cookies", "This site does not display advertising and sets no advertising cookies. If that ever changes, this policy will be updated before any ad is served.",
            "Analytics", "We measure aggregate traffic (page views and referrers) with Cloudflare Web Analytics, which sets no cookies and does not fingerprint visitors.",
            "Hosting and CDN", "Pages are delivered through Cloudflare. As with any host, technical request data such as IP address and user agent may be processed to deliver and protect the site.",
            "Downloads, choices and contact", "Downloadable data files are public and need no registration. We do not sell personal information. Questions about this policy: contact@analogouscolors.com.",
            "Last updated: December 2026"],
        'es' => ["Privacidad", "Política de privacidad", "Analogous Colors es un sitio de referencia estático. Esta página explica qué datos intervienen al visitarlo.",
            "Sin cuentas ni formularios", "El sitio no tiene acceso, cuentas de usuario, formularios ni base de datos en tiempo de ejecución. Las conversiones y la búsqueda se realizan en tu navegador; no te pedimos datos personales.",
            "Publicidad y cookies", "Este sitio no muestra publicidad ni utiliza cookies publicitarias. Si eso cambiara, esta política se actualizará antes de servir cualquier anuncio.",
            "Analítica", "Medimos el tráfico agregado (páginas vistas y procedencia) con Cloudflare Web Analytics, que no usa cookies ni huellas del visitante.",
            "Alojamiento y CDN", "Las páginas se sirven mediante Cloudflare. Como cualquier proveedor, puede procesar datos técnicos de la solicitud, como dirección IP y agente de usuario, para entregar y proteger el sitio.",
            "Descargas, opciones y contacto", "Los archivos descargables son públicos y no requieren registro. No vendemos información personal. Dudas sobre esta política: contact@analogouscolors.com.",
            "Última actualización: diciembre de 2026"],
        'de' => ["Datenschutz", "Datenschutzerklärung", "Analogous Colors ist eine statische Referenzseite. Hier erläutern wir, welche Daten beim Besuch anfallen.",
            "Keine Konten oder Formulare", "Die Seite hat kein Login, keine Nutzerkonten, keine Formulare und keine Datenbank zur Laufzeit. Umrechnungen und Suche laufen im Browser; wir fragen keine persönlichen Daten ab.",
            "Werbung und Cookies", "Die Seite zeigt keine Werbung und setzt keine Werbe-Cookies. Sollte sich das ändern, wird diese Erklärung aktualisiert, bevor Anzeigen geschaltet werden.",
            "Analyse", "Wir messen aggregierten Traffic (Seitenaufrufe, Verweise) mit Cloudflare Web Analytics – ohne Cookies und ohne Fingerabdrücke von Besuchern.",
            "Hosting und CDN", "Die Seiten werden über Cloudflare ausgeliefert. Wie jeder Hoster kann Cloudflare technische Anfragedaten wie IP-Adresse und User-Agent verarbeiten, um die Seite auszuliefern und zu schützen.",
            "Downloads, Wahlmöglichkeiten und Kontakt", "Die herunterladbaren Dateien sind öffentlich und benötigen keine Registrierung. Wir verkaufen keine personenbezogenen Daten. Fragen zu dieser Erklärung: contact@analogouscolors.com.",
            "Zuletzt aktualisiert: Dezember 2026"],
        'fr' => ["Confidentialité", "Politique de confidentialité", "Analogous Colors est un site de référence statique. Cette page explique quelles données sont en jeu lors de votre visite.",
            "Aucun compte ni formulaire", "Le site ne comporte ni connexion, ni comptes utilisateurs, ni formulaires, ni base de données à l'exécution. Les conversions et la recherche fonctionnent dans votre navigateur ; nous ne demandons aucune donnée personnelle.",
            "Publicité et cookies", "Le site n'affiche aucune publicité et ne dépose aucun cookie publicitaire. En cas de changement, cette politique sera mise à jour avant toute diffusion d'annonces.",
            "Analyse", "Nous mesurons le trafic agrégé (pages vues, provenance) via Cloudflare Web Analytics, sans cookie ni empreinte du visiteur.",
            "Hébergement et CDN", "Les pages sont servies via Cloudflare. Comme tout hébergeur, des données techniques telles qu'une adresse IP et l'agent utilisateur peuvent être traitées pour distribuer et protéger le site.",
            "Téléchargements, choix et contact", "Les fichiers téléchargeables sont publics et ne demandent aucune inscription. Nous ne vendons pas de données personnelles. Questions sur cette politique : contact@analogouscolors.com.",
            "Dernière mise à jour : décembre 2026"],
        'cn' => ["隐私政策", "隐私政策", "Analogous Colors 是纯静态资料站。本页说明访问本站时涉及哪些数据。",
            "无账户与表单", "本站没有登录、用户账户、表单，运行时也没有数据库。色值换算与搜索都在浏览器内完成，我们不要求你提交个人信息。",
            "广告与 Cookie", "本站不展示任何广告，也不使用广告 Cookie。若未来情况有变，我们会先更新本页说明，再作调整。",
            "访问统计", "我们使用 Cloudflare Web Analytics 统计整体流量（页面浏览与来源），它不设 Cookie，也不对访客做指纹识别。",
            "托管与 CDN", "页面通过 Cloudflare 分发。与任何托管服务一样，为交付和保护站点，可能会处理 IP 地址、浏览器标识等技术请求数据。",
            "下载、你的选择与联系", "可下载的数据文件公开，无需注册。我们不出售个人信息。对本政策有疑问，请发信至 contact@analogouscolors.com。",
            "最后更新：2026 年 12 月"],
        'tw' => ["隱私政策", "隱私政策", "Analogous Colors 是純靜態資料站。本頁說明造訪本站時涉及哪些資料。",
            "無帳戶與表單", "本站沒有登入、使用者帳戶、表單，執行時也沒有資料庫。色值換算與搜尋都在瀏覽器內完成，我們不要求你提交個人資訊。",
            "廣告與 Cookie", "本站不顯示任何廣告，亦不使用廣告 Cookie。若未來情況有變，我們會先更新本頁說明，再作調整。",
            "造訪統計", "我們使用 Cloudflare Web Analytics 統計整體流量（頁面瀏覽與來源），它不設 Cookie，也不對訪客做指紋辨識。",
            "託管與 CDN", "頁面透過 Cloudflare 分發。與任何託管服務相同，為交付與保護網站，可能處理 IP 位址、瀏覽器識別等技術請求資料。",
            "下載、你的選擇與聯絡", "可下載的資料檔案公開，無需註冊。我們不出售個人資訊。對本政策有疑問，請寄信至 contact@analogouscolors.com。",
            "最後更新：2026 年 12 月"],
        'jp' => ["プライバシー", "プライバシーポリシー", "Analogous Colors は静的な色の参照サイトです。訪問時に扱われるデータを説明します。",
            "アカウントとフォーム", "当サイトにはログイン、ユーザーアカウント、フォーム、実行時のデータベースはありません。色の変換や検索はブラウザ内で行われ、個人情報の入力を求めることはありません。",
            "広告と Cookie", "当サイトは広告を表示せず、広告用Cookieも設定しません。将来変更する場合は、広告の掲載前に本ポリシーを更新します。",
            "アクセス解析", "Cloudflare Web Analytics で閲覧ページや参照元などの全体傾向を計測しています。Cookie を使わず、訪問者のフィンガープリント取得も行いません。",
            "ホスティングと CDN", "ページは Cloudflare 経由で配信されます。他のホスティングと同様、配信と保護のため IP アドレスやユーザーエージェントなどの技術情報が処理される場合があります。",
            "ダウンロード、選択とお問い合わせ", "ダウンロード用データは公開されており登録は不要です。個人情報を販売することはありません。本ポリシーについてのお問い合わせは contact@analogouscolors.com まで。",
            "最終更新：2026 年 12 月"],
        'kr' => ["개인정보", "개인정보 처리방침", "Analogous Colors는 정적 색상 참조 사이트입니다. 방문 시 어떤 데이터가 관련되는지 설명합니다.",
            "계정 및 양식 없음", "이 사이트에는 로그인, 사용자 계정, 양식, 실행 시 데이터베이스가 없습니다. 색상 변환과 검색은 브라우저에서 이루어지며 개인 정보를 제출하도록 요청하지 않습니다.",
            "광고 및 쿠키", "이 사이트는 광고를 표시하지 않으며 광고 쿠키를 설정하지 않습니다. 변경이 있으면 광고 게시 전 본 방침을 먼저 갱신합니다.",
            "분석", "Cloudflare Web Analytics로 페이지 조회·유입 같은 전체 트래픽을 측정하며, 쿠키를 쓰지 않고 방문자 지문도 수집하지 않습니다.",
            "호스팅 및 CDN", "페이지는 Cloudflare를 통해 제공됩니다. 다른 호스팅과 마찬가지로 전달 및 보호를 위해 IP 주소, 사용자 에이전트 같은 기술적 요청 데이터가 처리될 수 있습니다.",
            "다운로드, 선택 및 문의", "다운로드 파일은 공개되어 있으며 가입이 필요하지 않습니다. 개인 정보를 판매하지 않습니다. 이 방침에 관한 문의는 contact@analogouscolors.com으로 보내 주세요.",
            "최종 업데이트: 2026년 12월"],
        'pt' => ["Privacidade", "Política de privacidade", "O Analogous Colors é um site de referência estático. Esta página explica que dados estão envolvidos na sua visita.",
            "Sem contas ou formulários", "O site não tem login, contas de usuário, formulários nem banco de dados em execução. Conversões e busca funcionam no seu navegador; não pedimos dados pessoais.",
            "Publicidade e cookies", "Este site não exibe publicidade nem define cookies publicitários. Se isso mudar, esta política será atualizada antes de qualquer anúncio.",
            "Análise", "Medimos o tráfego agregado (páginas vistas e origens) com o Cloudflare Web Analytics, que não usa cookies nem impressão digital do visitante.",
            "Hospedagem e CDN", "As páginas são servidas pela Cloudflare. Como qualquer provedor, dados técnicos da requisição, como endereço IP e agente do usuário, podem ser processados para entregar e proteger o site.",
            "Downloads, escolhas e contato", "Os arquivos para download são públicos e não exigem cadastro. Não vendemos informações pessoais. Dúvidas sobre esta política: contact@analogouscolors.com.",
            "Última atualização: dezembro de 2026"],
        'ru' => ["Конфиденциальность", "Политика конфиденциальности", "Analogous Colors — статический справочник цветов. Здесь описано, какие данные затрагиваются при посещении сайта.",
            "Нет аккаунтов и форм", "На сайте нет входа, учётных записей, форм и базы данных во время работы. Преобразования и поиск выполняются в браузере; мы не просим указывать личные данные.",
            "Реклама и файлы cookie", "Сайт не показывает рекламу и не устанавливает рекламные файлы cookie. При изменениях эта политика будет обновлена до запуска рекламы.",
            "Аналитика", "Мы измеряем агрегированный трафик (просмотры страниц и источники переходов) через Cloudflare Web Analytics — без cookie и без «отпечатка» посетителей.",
            "Хостинг и CDN", "Страницы отдаются через Cloudflare. Как и любой хостинг, для доставки и защиты сайта он может обрабатывать технические данные запроса, например IP-адрес и User-Agent.",
            "Загрузки, выбор и контакты", "Файлы для скачивания общедоступны и не требуют регистрации. Мы не продаём личную информацию. Вопросы по политике: contact@analogouscolors.com.",
            "Обновлено: декабрь 2026"],
        'it' => ["Privacy", "Informativa sulla privacy", "Analogous Colors è un sito di riferimento statico. Questa pagina spiega quali dati sono coinvolti durante la visita.",
            "Nessun account o modulo", "Il sito non ha accesso, account utente, moduli né database in esecuzione. Conversioni e ricerca avvengono nel browser; non chiediamo dati personali.",
            "Pubblicità e cookie", "Il sito non mostra pubblicità e non imposta cookie pubblicitari. In caso di cambiamenti, questa informativa sarà aggiornata prima di qualsiasi annuncio.",
            "Analisi", "Misuriamo il traffico aggregato (pagine viste e provenienze) con Cloudflare Web Analytics, che non usa cookie né impronte del visitatore.",
            "Hosting e CDN", "Le pagine sono distribuite tramite Cloudflare. Come ogni provider, per distribuire e proteggere il sito possono essere trattati dati tecnici della richiesta, come indirizzo IP e user agent.",
            "Download, scelte e contatto", "I file scaricabili sono pubblici e non richiedono registrazione. Non vendiamo informazioni personali. Domande su questa informativa: contact@analogouscolors.com.",
            "Ultimo aggiornamento: dicembre 2026"],
        'id' => ["Privasi", "Kebijakan privasi", "Analogous Colors adalah situs referensi statis. Halaman ini menjelaskan data yang terlibat saat Anda mengunjunginya.",
            "Tanpa akun atau formulir", "Situs ini tidak memiliki login, akun pengguna, formulir, maupun basis data saat berjalan. Konversi dan pencarian berjalan di browser; kami tidak meminta data pribadi.",
            "Iklan dan cookie", "Situs ini tidak menampilkan iklan dan tidak memasang cookie periklanan. Jika berubah, kebijakan ini akan diperbarui sebelum iklan apa pun ditampilkan.",
            "Analitik", "Kami mengukur lalu lintas agregat (halaman yang dilihat dan sumber kunjungan) dengan Cloudflare Web Analytics, yang tidak memasang cookie dan tidak membuat sidik jari pengunjung.",
            "Hosting dan CDN", "Halaman disajikan melalui Cloudflare. Seperti penyedia lainnya, data teknis permintaan seperti alamat IP dan user agent dapat diproses untuk menyajikan dan melindungi situs.",
            "Unduhan, pilihan, dan kontak", "Berkas unduhan bersifat publik dan tidak perlu pendaftaran. Kami tidak menjual informasi pribadi. Pertanyaan tentang kebijakan ini: contact@analogouscolors.com.",
            "Terakhir diperbarui: Desember 2026"],
        'nl' => ["Privacy", "Privacybeleid", "Analogous Colors is een statische referentiesite. Deze pagina legt uit welke gegevens bij een bezoek een rol spelen.",
            "Geen accounts of formulieren", "De site heeft geen login, gebruikersaccounts, formulieren of database tijdens gebruik. Omrekeningen en zoeken gebeuren in je browser; we vragen geen persoonsgegevens.",
            "Advertenties en cookies", "De site toont geen advertenties en plaatst geen advertentiecookies. Mocht dit veranderen, dan wordt dit beleid bijgewerkt vóór advertenties worden getoond.",
            "Analyse", "We meten geaggregeerd verkeer (paginaweergaven en verwijzers) met Cloudflare Web Analytics, zonder cookies en zonder vingerafdrukken van bezoekers vast te leggen.",
            "Hosting en CDN", "Pagina's worden via Cloudflare geleverd. Zoals elke host kunnen technische verzoekgegevens zoals IP-adres en user-agent worden verwerkt om de site te leveren en te beschermen.",
            "Downloads, keuzes en contact", "Downloadbare bestanden zijn openbaar en vragen geen registratie. We verkopen geen persoonsgegevens. Vragen over dit beleid: contact@analogouscolors.com.",
            "Laatst bijgewerkt: december 2026"],
        'pl' => ["Prywatność", "Polityka prywatności", "Analogous Colors to statyczny serwis referencyjny. Ta strona wyjaśnia, jakie dane są związane z odwiedzinami.",
            "Brak kont i formularzy", "Serwis nie ma logowania, kont użytkowników, formularzy ani bazy danych w czasie działania. Konwersje i wyszukiwanie działają w przeglądarce; nie prosimy o dane osobowe.",
            "Reklamy i pliki cookie", "Serwis nie wyświetla reklam ani nie ustawia plików cookie reklam. W razie zmian polityka zostanie zaktualizowana przed emisją reklam.",
            "Analityka", "Mierzymy ruch zbiorczy (wyświetlenia stron i źródła odwiedzin) za pomocą Cloudflare Web Analytics, który nie używa plików cookie ani nie identyfikuje odwiedzających po sygnaturze.",
            "Hosting i CDN", "Strony są dostarczane przez Cloudflare. Jak każdy dostawca, do dostarczania i ochrony serwisu może przetwarzać techniczne dane żądania, np. adres IP i user agent.",
            "Pliki do pobrania, wybory i kontakt", "Pliki do pobrania są publiczne i nie wymagają rejestracji. Nie sprzedajemy danych osobowych. Pytania o politykę: contact@analogouscolors.com.",
            "Ostatnia aktualizacja: grudzień 2026"],
        'tr' => ["Gizlilik", "Gizlilik politikası", "Analogous Colors statik bir renk referans sitesidir. Bu sayfa, siteyi ziyaret ederken hangi verilerin söz konusu olduğunu açıklar.",
            "Hesap veya form yok", "Sitede giriş, kullanıcı hesabı, form veya çalışma anında veritabanı bulunmaz. Dönüşümler ve arama tarayıcıda yapılır; kişisel bilgi göndermeniz istenmez.",
            "Reklam ve çerezler", "Bu site reklam görüntülemez ve reklam çerezi yerleştirmez. Bir değişiklik olursa politikamız reklam sunulmadan önce güncellenir.",
            "Analitik", "Toplam trafiği (sayfa görüntülemeleri ve kaynaklar) Cloudflare Web Analytics ile ölçüyoruz; çerez kullanmaz ve ziyaretçi parmak izi çıkarmaz.",
            "Barındırma ve CDN", "Sayfalar Cloudflare üzerinden sunulur. Her barındırıcı gibi, siteyi sunmak ve korumak için IP adresi ve kullanıcı aracısı gibi teknik istek verileri işlenebilir.",
            "İndirmeler, seçimler ve iletişim", "İndirilebilir dosyalar herkese açıktır ve kayıt gerektirmez. Kişisel bilgi satmıyoruz. Bu politika hakkında: contact@analogouscolors.com.",
            "Son güncelleme: Aralık 2026"],
        'cs' => ["Soukromí", "Zásady ochrany soukromí", "Analogous Colors je statický referenční web. Tato stránka vysvětluje, jaká data se při návštěvě uplatňují.",
            "Žádné účty ani formuláře", "Web nemá přihlášení, uživatelské účty, formuláře ani databázi za běhu. Převody a vyhledávání probíhají v prohlížeči; nežádáme o osobní údaje.",
            "Reklama a cookies", "Web nezobrazuje reklamy ani nenastavuje reklamní cookies. Pokud by se to změnilo, zásady budou aktualizovány dříve, než se reklamy zobrazí.",
            "Analytika", "Souhrnný provoz (zobrazení stránek a zdroje) měříme přes Cloudflare Web Analytics, které nepoužívá cookies ani nesebírá otisky návštěvníků.",
            "Hosting a CDN", "Stránky jsou doručovány přes Cloudflare. Jako každý poskytovatel může pro doručení a ochranu webu zpracovávat technická data požadavku, např. IP adresu a user agent.",
            "Stahování, volby a kontakt", "Soubory ke stažení jsou veřejné a nevyžadují registraci. Osobní informace neprodáváme. Dotazy k těmto zásadám: contact@analogouscolors.com.",
            "Poslední aktualizace: prosinec 2026"],
        'ar' => ["الخصوصية", "سياسة الخصوصية", "Analogous Colors موقع مرجعي ثابت. توضح هذه الصفحة ما تتضمنه زيارتك من بيانات.",
            "لا حسابات ولا نماذج", "لا يوجد تسجيل دخول أو حسابات مستخدمين أو نماذج أو قاعدة بيانات أثناء التشغيل. تتم التحويلات والبحث في متصفحك، ولا نطلب بيانات شخصية.",
            "الإعلانات وملفات تعريف الارتباط", "لا يعرض الموقع إعلانات ولا يضع ملفات تعريف ارتباط إعلانية. وإذا تغيّر ذلك، فسيُحدَّث هذا البيان قبل عرض أي إعلان.",
            "التحليلات", "نقيس الحجم الإجمالي للزيارات (مشاهدات الصفحات ومصادرها) باستخدام Cloudflare Web Analytics، وهو لا يستخدم ملفات تعريف الارتباط ولا يتتبع بصمة الزوار.",
            "الاستضافة وشبكة التوصيل", "تُقدَّم الصفحات عبر Cloudflare. كما في أي مزود استضافة، قد تُعالَج بيانات تقنية للطلب مثل عنوان IP ووكيل المستخدم لتوصيل الموقع وحمايته.",
            "التنزيلات والخيارات والتواصل", "ملفات التنزيل متاحة للجميع ولا تتطلب تسجيلاً. لا نبيع المعلومات الشخصية. للاستفسار عن هذه السياسة: contact@analogouscolors.com.",
            "آخر تحديث: ديسمبر 2026"],
        'hi' => ["गोपनीयता", "गोपनीयता नीति", "Analogous Colors एक स्थिर रंग संदर्भ साइट है। यह पृष्ठ बताता है कि आपकी यात्रा में कौन-से डेटा शामिल होते हैं।",
            "कोई खाता या फ़ॉर्म नहीं", "इस साइट पर लॉगिन, उपयोगकर्ता खाते, फ़ॉर्म या चलते समय डेटाबेस नहीं है। रंग रूपांतरण और खोज आपके ब्राउज़र में होते हैं; हम व्यक्तिगत जानकारी मांगते नहीं हैं।",
            "विज्ञापन और कुकीज़", "यह साइट विज्ञापन नहीं दिखाती और कोई विज्ञापन कुकीज़ नहीं लगाती। यदि यह बदले, तो विज्ञापन दिखाने से पहले यह नीति अद्यतन की जाएगी।",
            "विश्लेषण", "हम कुल ट्रैफ़िक (पृष्ठ देखे जाना और स्रोत) Cloudflare Web Analytics से मापते हैं, जो कोई cookie नहीं लगाता और आगंतुकों की फ़िंगरप्रिंट नहीं बनाता।",
            "होस्टिंग और CDN", "पृष्ठ Cloudflare के माध्यम से दिए जाते हैं। किसी भी होस्ट की तरह, साइट पहुँचाने और सुरक्षित रखने के लिए IP पता और user-agent जैसे तकनीकी अनुरोध डेटा संसाधित हो सकते हैं।",
            "डाउनलोड, विकल्प और संपर्क", "डाउनलोड फ़ाइलें सार्वजनिक हैं और पंजीकरण नहीं मांगतीं। हम व्यक्तिगत जानकारी बेचते नहीं हैं। इस नीति के बारे में: contact@analogouscolors.com।",
            "अंतिम अद्यतन: दिसंबर 2026"],
        'vi' => ["Quyền riêng tư", "Chính sách quyền riêng tư", "Analogous Colors là trang tham khảo màu tĩnh. Trang này giải thích dữ liệu liên quan khi bạn truy cập.",
            "Không có tài khoản hay biểu mẫu", "Trang web không có đăng nhập, tài khoản người dùng, biểu mẫu hay cơ sở dữ liệu khi chạy. Chuyển đổi và tìm kiếm diễn ra trong trình duyệt; chúng tôi không yêu cầu thông tin cá nhân.",
            "Quảng cáo và cookie", "Trang này không hiển thị quảng cáo và không đặt cookie quảng cáo. Nếu thay đổi, chính sách sẽ được cập nhật trước khi bất kỳ quảng cáo nào hiển thị.",
            "Phân tích", "Chúng tôi đo lưu lượng tổng hợp (lượt xem trang và nguồn referral) bằng Cloudflare Web Analytics, không đặt cookie và không lấy dấu vết ngón tay người truy cập.",
            "Lưu trữ và CDN", "Các trang được phân phối qua Cloudflare. Như mọi nhà cung cấp, dữ liệu yêu cầu kỹ thuật như địa chỉ IP và user agent có thể được xử lý để phân phối và bảo vệ trang.",
            "Tải xuống, lựa chọn và liên hệ", "Tệp tải xuống là công khai và không cần đăng ký. Chúng tôi không bán thông tin cá nhân. Câu hỏi về chính sách: contact@analogouscolors.com.",
            "Cập nhật lần cuối: tháng 12 năm 2026"],
        'fa' => ["حریم خصوصی", "سیاست حفظ حریم خصوصی", "Analogous Colors یک سایت مرجع رنگ ایستا است. این صفحه توضیح میدهد هنگام بازدید چه دادههایی مطرح میشود.",
            "بدون حساب و فرم", "این سایت ورود، حساب کاربری، فرم یا پایگاه داده در زمان اجرا ندارد. تبدیلها و جستجو در مرورگر شما انجام میشود و اطلاعات شخصی درخواست نمیکنیم.",
            "تبلیغات و کوکیها", "این سایت تبلیغ نمایش نمی‌دهد و کوکی تبلیغاتی تنظیم نمی‌کند. در صورت تغییر، پیش از نمایش تبلیغ این سیاست به‌روز می‌شود.",
            "تحلیل", "ترافیک تجمیعی (نمایش صفحات و منابع) را با Cloudflare Web Analytics اندازه‌گیری می‌کنیم؛ این ابزار کوکی نمی‌گذارد و اثر انگشت بازدیدکننده نمی‌سازد.",
            "میزبانی و CDN", "صفحات از طریق Cloudflare ارائه میشوند. مانند هر میزبان دیگری، برای تحویل و محافظت از سایت ممکن است دادههای فنی درخواست مانند نشانی IP و عامل کاربر پردازش شود.",
            "دانلودها، انتخابها و تماس", "فایلهای دانلود عمومی هستند و نیازی به ثبتنام ندارند. اطلاعات شخصی نمیفروشیم. پرسش درباره این سیاست: contact@analogouscolors.com.",
            "آخرین بهروزرسانی: دسامبر 2026"],
        'uk' => ["Конфіденційність", "Політика конфіденційності", "Analogous Colors — статичний довідник кольорів. Ця сторінка пояснює, які дані задіяні під час відвідування.",
            "Без акаунтів і форм", "Сайт не має входу, облікових записів, форм і бази даних під час роботи. Перетворення та пошук виконуються у браузері; ми не просимо особистих даних.",
            "Реклама та cookie", "Сайт не показує рекламу й не встановлює рекламні cookie. У разі змін політику буде оновлено до запуску будь-якої реклами.",
            "Аналітика", "Ми вимірюємо сукупний трафік (перегляди сторінок і джерела) за допомогою Cloudflare Web Analytics — без cookie та без зняття «відбитка» відвідувачів.",
            "Хостинг і CDN", "Сторінки подаються через Cloudflare. Як і будь-який хостинг, для доставки й захисту сайту він може обробляти технічні дані запиту, наприклад IP-адресу та User-Agent.",
            "Завантаження, вибір і контакти", "Файли для завантаження публічні й не потребують реєстрації. Ми не продаємо особисту інформацію. Питання щодо політики: contact@analogouscolors.com.",
            "Оновлено: грудень 2026"],
        'th' => ["ความเป็นส่วนตัว", "นโยบายความเป็นส่วนตัว", "Analogous Colors เป็นเว็บอ้างอิงสีแบบคงที่ หน้านี้อธิบายว่าข้อมูลใดเกี่ยวข้องเมื่อคุณเข้าชม",
            "ไม่มีบัญชีหรือแบบฟอร์ม", "เว็บไม่มีการเข้าสู่ระบบ บัญชีผู้ใช้ แบบฟอร์ม หรือฐานข้อมูลขณะทำงาน การแปลงค่าและการค้นหาทำในเบราว์เซอร์ เราไม่ขอข้อมูลส่วนบุคคล",
            "โฆษณาและคุกกี้", "เว็บนี้ไม่แสดงโฆษณาและไม่วางคุกกี้โฆษณา หากมีการเปลี่ยนแปลง นโยบายนี้จะอัปเดตก่อนแสดงโฆษณาใด ๆ",
            "การวิเคราะห์", "เราวัดการรับชมโดยรวม (จำนวนการดูหน้าและแหล่งที่มา) ด้วย Cloudflare Web Analytics ซึ่งไม่ใช้คุกกี้และไม่สร้างลายนิ้วมือผู้เข้าใช้",
            "โฮสติ้งและ CDN", "หน้าเว็บถูกส่งผ่าน Cloudflare เช่นเดียวกับผู้ให้บริการทั่วไป ข้อมูลทางเทคนิคของคำขอ เช่น ที่อยู่ IP และ user agent อาจถูกประมวลผลเพื่อส่งและปกป้องเว็บ",
            "ดาวน์โหลด ทางเลือก และติดต่อ", "ไฟล์ดาวน์โหลดเป็นสาธารณะและไม่ต้องลงทะเบียน เราไม่ขายข้อมูลส่วนบุคคล สอบถามเกี่ยวกับนโยบาย: contact@analogouscolors.com",
            "อัปเดตล่าสุด: ธันวาคม 2026"],
        'bn' => ["গোপনীয়তা", "গোপনীয়তা নীতি", "Analogous Colors একটি স্থির রঙের তথ্যসূত্র সাইট। এই পৃষ্ঠায় ভিজিটের সাথে সম্পর্কিত তথ্য ব্যাখ্যা করা হয়েছে।",
            "কোনো অ্যাকাউন্ট বা ফর্ম নেই", "সাইটে লগইন, ব্যবহারকারী অ্যাকাউন্ট, ফর্ম বা চলাকালীন ডাটাবেস নেই। রূপান্তর ও অনুসন্ধান আপনার ব্রাউজারে হয়; আমরা ব্যক্তিগত তথ্য চাই না।",
            "বিজ্ঞাপন ও কুকি", "এই সাইট বিজ্ঞাপন দেখায় না এবং কোনো বিজ্ঞাপন কুকি বসায় না। পরিবর্তন হলে যেকোনো বিজ্ঞাপনের আগে এই নীতি হালনাগাদ করা হবে।",
            "বিশ্লেষণ", "আমরা Cloudflare Web Analytics দিয়ে সামগ্রিক ট্রাফিক (পৃষ্ঠা দর্শন ও উৎস) মেপে থাকি, যা কোনো কুকি বসায় না এবং দর্শকের ফিঙ্গারপ্রিন্ট তৈরি করে না।",
            "হোস্টিং ও CDN", "পৃষ্ঠাগুলো Cloudflare-এর মাধ্যমে সরবরাহ হয়। যেকোনো হোস্টের মতো, সাইট সরবরাহ ও সুরক্ষার জন্য IP ঠিকানা ও ইউজার এজেন্টের মতো প্রযুক্তিগত অনুরোধ তথ্য প্রক্রিয়া হতে পারে।",
            "ডাউনলোড, পছন্দ ও যোগাযোগ", "ডাউনলোড ফাইলগুলো উন্মুক্ত এবং নিবন্ধনের প্রয়োজন নেই। আমরা ব্যক্তিগত তথ্য বিক্রি করি না। এই নীতি সম্পর্কে: contact@analogouscolors.com।",
            "সর্বশেষ হালনাগাদ: ডিসেম্বর 2026"],
        'ms' => ["Privasi", "Dasar privasi", "Analogous Colors ialah laman rujukan warna statik. Halaman ini menerangkan data yang terlibat semasa anda melawat.",
            "Tiada akaun atau borang", "Laman ini tiada log masuk, akaun pengguna, borang atau pangkalan data semasa berjalan. Penukaran dan carian berlaku dalam pelayar; kami tidak meminta maklumat peribadi.",
            "Iklan dan kuki", "Laman ini tidak memaparkan iklan dan tidak menetapkan kuki iklan. Jika berubah, dasar ini akan dikemas kini sebelum mana-mana iklan dipaparkan.",
            "Analitik", "Kami mengukur jumlah keseluruhan trafik (paparan halaman dan sumber) dengan Cloudflare Web Analytics, yang tidak menggunakan kuki mahupun cap jari pelawat.",
            "Pengebalan dan CDN", "Halaman disampaikan melalui Cloudflare. Seperti mana-mana penyedia, data teknikal permintaan seperti alamat IP dan user agent boleh diproses untuk menyampaikan dan melindungi laman.",
            "Muat turun, pilihan dan hubungan", "Fail muat turun adalah awam dan tidak memerlukan pendaftaran. Kami tidak menjual maklumat peribadi. Soalan tentang dasar ini: contact@analogouscolors.com.",
             "Kemas kini terakhir: Disember 2026"],
    ];
    // R1b/R2（老板 12-23 21:4x 批准全站开广告·总管令「先文案后断言」）：广告披露节 24 语覆盖，
    // 单源＝database/privacy-ads-disclosure.php（口径对齐线上老站隐私页实测披露）。
    $adv = require __DIR__ . '/../database/privacy-ads-disclosure.php';
    foreach ($adv as $al2 => $pair2) {
        if (isset($copy[$al2]) && count($copy[$al2]) >= 7) { $copy[$al2][5] = $pair2[0]; $copy[$al2][6] = $pair2[1]; }
    }
    // GA 复位（总管更正令 12-23：id 归案 G-7N2BR7QV6Z，当年摘除＝GA+自售广告一起下线非 id 失效）：
    // [7]/[8] 覆盖为 380050b 前逐字原文＋CF 并陈（见 privacy-ga-restored.php 头注）。
    $gatab = require __DIR__ . '/../database/privacy-ga-restored.php';
    foreach ($gatab as $lg3 => $pair3) {
        if (isset($copy[$lg3]) && count($copy[$lg3]) >= 9) { $copy[$lg3][7] = $pair3[0]; $copy[$lg3][8] = $pair3[1]; }
    }
    return $copy[$lang] ?? $copy['en'];
}

function pagePrivacy(string $lang): string
{
    $c = privacyCopy($lang);
    $body = '<h1>' . h($c[1]) . '</h1><p class="lead">' . h($c[2]) . '</p>';
    foreach ([[3, 4], [5, 6], [7, 8], [9, 10], [11, 12]] as [$hk, $bk]) {
        $body .= '<h2>' . h($c[$hk]) . '</h2><p>' . h($c[$bk]) . '</p>';
    }
    $body .= '<p><small>' . h($c[13]) . '</small></p>'
           . '<p><a href="' . h(pageUrl($lang, 'contact/')) . '">' . h(infoCopy($lang)[1]) . '</a></p>';
    return devShell($lang, $c[1] . ' — Analogous Colors', $c[2], $body, 'privacy/');
}

/**
 * /tools/ 全功能索引（总管定案 12-23）：主页只留任务四块，全量入口在此。
 * 组×页＝4 组 33 面；页面存在性＝coverage truth 裁决（零死链）；
 * 面名标签复用 database/glossary-facetitles-12.tsv（段四术语表提前吃线）。
 */
function renderTools(string $lang): string
{
    static $labels = null;
    if ($labels === null) {
        $labels = [];
        $fp = __DIR__ . '/../database/glossary-facetitles-12.tsv';
        if (is_file($fp)) {
            $rows = file($fp);
            $hdr = array_slice($rows, 1);
            if ($hdr) {
                foreach (explode("\t", rtrim((string) $rows[0], "\r\n")) as $i => $hlg) {
                    $GLOBALS['FT_COLS'][$i] = strtolower(trim($hlg));
                }
                foreach ($hdr as $ln) {
                    $c = explode("\t", rtrim($ln, "\r\n"));
                    $slug = $c[0] ?? '';
                    if ($slug === '') { continue; }
                    foreach ($GLOBALS['FT_COLS'] as $i => $lgKey) { $labels[$slug][$lgKey] = trim($c[$i] ?? ''); }
                }
            }
        }
    }
    $GH = [
        'en' => ['Find & explore a color', 'Make palettes & take data', 'Accessibility', 'Color cultures & site info'],
        'de' => ['Farbe finden & entdecken', 'Paletten erstellen & Daten holen', 'Barrierefreiheit', 'Farbkulturen & Seiten-Infos'],
        'es' => ['Buscar y explorar un color', 'Crear paletas y obtener datos', 'Accesibilidad', 'Culturas del color e info del sitio'],
        'fr' => ['Trouver et explorer une couleur', 'Créer des palettes et récupérer des données', 'Accessibilité', 'Cultures couleur et infos du site'],
        'pt' => ['Encontrar e explorar uma cor', 'Criar paletas e baixar dados', 'Acessibilidade', 'Culturas de cores e info do site'],
        'ru' => ['Найти и изучить цвет', 'Палитры и выгрузка данных', 'Доступность', 'Культура цвета и о сайте'],
        'it' => ['Trova ed esplora un colore', 'Crea tavolozze ed esporta dati', 'Accessibilità', 'Culture del colore e info sul sito'],
        'jp' => ['色を探す・見る', 'パレット作成とデータ取得', 'アクセシビリティ', '色文化とサイト情報'],
        'cn' => ['查找与探索颜色', '生成色板与获取数据', '无障碍', '颜色文化与站点信息'],
        'tw' => ['尋找與探索顏色', '產生色板與取得資料', '無障礙', '顏色文化與站點資訊'],
        'kr' => ['색 찾기·탐색', '팔레트·데이터', '접근성', '색 문화와 사이트 정보'],
        'id' => ['Cari & jelajahi warna', 'Buat palet & ambil data', 'Aksesibilitas', 'Budaya warna & info situs'],
    ][$lang] ?? null;
    if ($GH === null) { $lang = 'en'; $GH = ['Find & explore a color', 'Make palettes & take data', 'Accessibility', 'Color cultures & site info']; }
    $groups = [
        [$GH[0], ['colors', 'color-name-finder', 'colors-that-go-with', 'concept', 'color-odds', 'better']],
        [$GH[1], ['analogous', 'safe-analogous', 'color-scale', 'color-converter', 'bulk-converter', 'image-color-picker', 'my-palettes', 'cmyk', 'downloads', 'data', 'color-names', 'guides']],
        [$GH[2], ['contrast', 'accessibility-checker', 'color-blindness', 'cvd-viewer', 'color-blindness-test', 'css-diff', 'audit-report', 'eaa-guide', 'accessibility-statement']],
        [$GH[3], ['traditional-colors', 'ral-classic', 'flags', 'color-meanings', 'about', 'contact', 'privacy']],
    ];
    $all = tasksFor($lang);
    $human = fn(string $s) => ucfirst(str_replace('-', ' ', $s));
    $body = '<h1>' . h($all['all']) . '</h1>' . "\n"
        . '<p class="lead">' . h($all['head']) . ' — ' . h($all['cards'][0][0]) . ' · ' . h($all['cards'][1][0]) . ' · ' . h($all['cards'][2][0]) . ' · ' . h($all['cards'][3][0]) . '</p>' . "\n";
    $listed = 0;
    foreach ($groups as [$gtitle, $slugs]) {
        $items = '';
        foreach ($slugs as $slug) {
            if (!function_exists('truthHas') || truthHas($lang, $slug)) {
                $lab = $labels[$slug][$lang] ?? $labels[$slug]['en'] ?? $human($slug);
                if ($lab === '') { $lab = $labels[$slug]['en'] !== '' ? $labels[$slug]['en'] : $human($slug); }
                $items .= '<a class="tcard" href="' . h(pageUrl($lang, $slug . '/')) . '">' . h($lab) . '</a>' . "\n";
                $listed++;
            }
        }
        if ($items !== '') {
            $body .= '<section class="tgroup"><h2>' . h($gtitle) . '</h2><div class="tgrid">' . $items . "</div></section>\n";
        }
    }
    $title = $all['all'] . ' — Analogous Colors';
    return devShell($lang, $title, $all['head'] . ' — ' . (string) $listed, $body, 'tools/');
}
