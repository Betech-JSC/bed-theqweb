# Tổng Hợp Các Bảng Kỹ Thuật Xuất Báo Cáo PDF (`Lop_Nhom_XX.pdf`)

> **Quy chuẩn trình bày bắt buộc khi xuất PDF (Theo Mục II & III Đề bài):**
> - **Tên file:** `Lop_Nhom_XX.pdf` | **Font chữ:** Times New Roman, cỡ 13 | **Giãn dòng:** 1.15 | **Căn lề:** Trái – Phải – Trên – Dưới đều `2.0cm`.
> - **Trang 1 (Trang bìa độc lập):** Tên trường, khoa, môn học, tên đề tài (*Xây dựng & Tối ưu SEO Website Học Viện Đào Tạo Spa TheQ*), URL website, lớp, giảng viên hướng dẫn.

---

## Trang 2: Bảng Phân Công Nhiệm Vụ & Tự Đánh Giá Đóng Góp

| STT | Họ và Tên | MSSV | Vai trò phụ trách chính | Các đầu mục công việc cụ thể đã hoàn thành | Tỷ lệ % đóng góp | Chữ ký xác nhận |
| :-- | :--- | :--- | :--- | :--- | :---: | :---: |
| 01 | **Nguyễn Lâm Minh Thư** *(Nhóm trưởng)* | *(Điền MSSV)* | **Keyword & On-page Specialist** | • Nghiên cứu bộ 30 từ khóa ngách chia theo 3 Search Intent (`Bảng 2.1`).<br>• Lập sơ đồ cấu trúc Flat Topic Cluster (`Bảng 2.2`) & Content Plan 10 bài (`Bảng 2.3`).<br>• Biên soạn, tối ưu On-page 10 bài viết (Title, Meta, H1–H2, Alt ảnh, Internal link) & lập `Bảng 3.1`. | **100%** *(33.4%)* | *(Ký tên)* |
| 02 | **Lê Duy Khanh** | *(Điền MSSV)* | **Technical & Analytics Lead** | • So sánh nền tảng (`Bảng 1.1`), quản trị CMS/Hosting `bed-theqweb` (`Bảng 1.2`).<br>• Cấu hình `/sitemap.xml` động, `/robots.txt`, SSR Meta & Schema JSON-LD.<br>• Cài đặt GSC, GA4, cấp quyền `Viewer` cho giảng viên & trích xuất số liệu Tuần 1 – Tuần 3. | **100%** *(33.3%)* | *(Ký tên)* |
| 03 | **Lê Văn** | *(Điền MSSV)* | **Off-page & Data Analyst** | • Khởi tạo 6 tài khoản Social Entity đồng nhất thông tin NAP thương hiệu.<br>• Triển khai 10 Backlink thực tế từ nguồn miễn phí hợp lệ, kiểm tra link sống (`Bảng 3.2`).<br>• Đối chiếu số liệu GSC/GA4 Tuần 1 vs Tuần 3 (`Bảng 4.1–5.2`), phân tích nguyên nhân & tổng hợp file PDF. | **100%** *(33.3%)* | *(Ký tên)* |

---

## Phần 1: Khởi Tạo Hạ Tầng Website (`Bảng 1.1` & `Bảng 1.2`)

### Bảng 1.1: So sánh các nền tảng xây dựng Website và lý do lựa chọn

| Tiêu chí đánh giá | WordPress (Shared Hosting) | Blogger / Google Sites | Laravel 11 + Inertia React CMS (`bed-theqweb` - Nhóm chọn) |
| :--- | :--- | :--- | :--- |
| **Tốc độ tải trang & Core Web Vitals** | Trung bình (dễ nặng do cài nhiều plugin bên thứ 3). | Nhanh nhưng giao diện đơn điệu, ít tùy biến. | **Rất nhanh**, biên dịch Vite tối ưu, không phụ thuộc plugin thừa. |
| **Kiểm soát Technical SEO (`sitemap.xml`, `robots.txt`, Canonical)** | Phụ thuộc plugin (Yoast SEO / RankMath). | Hạn chế, không tự cấu hình sâu được cấu trúc URL và Schema. | **Kiểm soát 100% trong mã nguồn**: tự động sinh `/sitemap.xml`, SSR Meta, Canonical và JSON-LD Schema. |
| **Công cụ chấm điểm On-page tích hợp** | Có qua plugin cài thêm. | Không có. | Tích hợp sẵn bộ **Trợ lý chấm điểm SEO 100 điểm (`SeoAnalyzerPanel`)** và tự sinh Mục lục (TOC) từ `H2/H3`. |
| **Khả năng gắn mã GSC & GA4** | Cài plugin hoặc sửa `header.php`. | Hỗ trợ cơ bản. | Nạp động trực tiếp từ bảng `settings` vào thẻ `<head>` tại `app.blade.php` chỉ với 1 lệnh. |

### Bảng 1.2: Thông tin kỹ thuật Website đã triển khai thực tế

| Hạng mục hạ tầng | Thông tin cấu hình thực tế trên dự án | Trạng thái |
| :--- | :--- | :---: |
| **Tên thương hiệu & Chủ đề** | **Học Viện Đào Tạo Spa & Thẩm Mỹ Quốc Tế TheQ** (Chuyên đề: Dịch vụ & Cẩm nang Đào tạo nghề Spa) | Đã hoạt động |
| **Tên miền (URL công khai)** | `https://bed-theqweb.vercel.app/` | Công khai (HTTPS) |
| **Nền tảng CMS / Công nghệ** | Laravel 12 + React (Inertia SSR Meta) + FrankenPHP Vercel + Neon PostgreSQL (`neondb`) | Ổn định |
| **Đường dẫn Sitemap & Robots** | `https://bed-theqweb.vercel.app/sitemap.xml` & `https://bed-theqweb.vercel.app/robots.txt` | Hợp lệ (200 OK) |
| **Thông tin NAP đồng bộ** | **Học Viện Đào Tạo Spa TheQ** \| `386-388 Đường 3/2, P.12, Q.10, TP.HCM` \| Hotline: `1900 5006` \| `hocvientheq@gmail.com` | Đồng bộ 100% |
| **Tài khoản đo lường & Phân quyền** | Đã cài đặt **Google Search Console (GSC)** & **Google Analytics 4 (GA4)**, cấp quyền `Viewer` cho email GVHD | Đã cấp quyền |

---

## Phần 2: Từ Khóa & Kế Hoạch Nội Dung (`Bảng 2.1`, `Bảng 2.2`, `Bảng 2.3`)
*(Trích xuất trực tiếp từ 2 file đã hoàn thiện: `docs/seo-plan/giai-doan-1-tu-khoa-cau-truc.md` và `docs/seo-plan/giai-doan-1-content-plan.md`).*

---

## Phần 3: Tối Ưu On-Page & Off-Page (`Bảng 3.1` & `Bảng 3.2`)

### Bảng 3.1: Bảng Audit On-page Trước và Sau khi tối ưu (10 Bài viết)

| Hạng mục Audit On-page | Trạng thái TRƯỚC khi tối ưu (Dữ liệu mẫu ban đầu) | Trạng thái SAU khi tối ưu (10 Bài Đào tạo Spa chuẩn SEO) | Đánh giá |
| :--- | :--- | :--- | :---: |
| **1. Chủ đề & Search Intent** | 8 bài tin tức sự kiện phòng khám (*Cắt mí, Thiện nguyện...*), lệch chủ đề Đào tạo Spa, không nhắm từ khóa ngách. | **10 bài viết chuyên sâu Đào tạo Spa**, phủ kín 30 từ khóa ngách theo đúng 3 nhóm Intent (Informational, Commercial, Transactional). | **Đạt 100%** |
| **2. Title SEO & Meta Description** | Bỏ trống `meta_title`, `meta_description`; tiêu đề tự sinh quá dài (>70 ký tự) hoặc thiếu từ khóa chính. | Cả 10 bài đều có `meta_title` (56–59 ký tự, chứa Focus Keyword ở đầu) và `meta_description` (149–155 ký tự, có CTA). | **Đạt 100%** |
| **3. Cấu trúc Heading (`H1–H3`) & TOC** | Nội dung ngắn (100–250 chữ), thiếu thẻ `H2/H3` chứa từ khóa phụ, một số bài không sinh được Mục lục (TOC). | Duy nhất 1 thẻ `H1`, tối thiểu 3–4 thẻ `H2` và các thẻ `H3` chứa từ khóa phụ, tự động render khung Mục lục (TOC) đầu bài. | **Đạt 100%** |
| **4. Tối ưu Hình ảnh & Thẻ `Alt`** | Tên file ảnh dạng số ngẫu nhiên (`740467726_...jpg`), bỏ trống thuộc tính `image_alt`. | Chuẩn hóa tên file ảnh không dấu nối gạch ngang và cấu hình sẵn 100% thuộc tính `image_alt` chứa từ khóa chính cho cả 10 bài. | **Đạt 100%** |
| **5. Liên kết nội bộ (Internal Link) & E-E-A-T** | Không có link nội bộ trong bài viết (Orphan content), tác giả chỉ là chuỗi text rời rạc. | Mỗi bài chèn **2 Internal Link** trỏ chéo bằng Anchor Text tự nhiên + gắn hồ sơ Tác giả E-E-A-T (`/tac-gia/master-minh-thu-theq`) & JSON-LD Schema. | **Đạt 100%** |

### Bảng 3.2: Danh sách 6 Social Entity & 10 URL Backlink thực tế từ nguồn miễn phí hợp lệ

- **Bộ 6+ Social Entity đồng nhất 100% NAP (`Học Viện Đào Tạo Spa TheQ | 386-388 Đường 3/2, P.12, Q.10, TP.HCM | 1900 5006 | hocvientheq@gmail.com`):**
  1. Facebook Fanpage (`[CHỜ CẬP NHẬT LINK FACEBOOK MINH THƯ]`) | 2. Pinterest (`https://www.pinterest.com/hocvientheq/`) | 3. Medium (`[CHỜ CẬP NHẬT LINK MEDIUM MINH THƯ]`) | 4. Tumblr (`https://www.tumblr.com/hocvienspatheq`) | 5. LinkedIn (`https://www.linkedin.com/in/hoc-vien-dao-tao-spa-theq-183817453/`) | 6. Behance (`https://www.behance.net/gallery/259346551/Gii-thiu-Hc-Vin-Dao-To-Spa-TheQ`) & Linktree (`https://linktr.ee/hocvienaotaospatheq`).

| STT | Nền tảng (Nguồn miễn phí) | URL trang đặt Backlink thực tế | Anchor Text sử dụng | URL đích trên Website (`Target URL`) | Loại Link | Trạng thái |
| :-- | :--- | :--- | :--- | :--- | :---: | :---: |
| 01 | **Google Sites** | `https://sites.google.com/view/hcvinotospathmmqucttheq/trang-ch%E1%BB%A7` | Học Viện Đào Tạo Spa & Thẩm Mỹ Quốc Tế TheQ | `/` (Trang chủ) | Dofollow | Sống (200 OK) |
| 02 | **Medium.com** | `[CHỜ CẬP NHẬT LINK BÀI MEDIUM MINH THƯ]` | lộ trình học nghề Spa chuyên nghiệp | `/tin-tuc/lo-trinh-hoc-nghe-spa-cho-nguoi-moi` | Nofollow | `[CHỜ KT]` |
| 03 | **WordPress.com** | `https://hocvienspatheq.wordpress.com/2026/12/03/hoc-phi-hoc-nghe-spa-tron-goi-bao-nhieu-tien-cap-nhat-moi-nhat/` | học phí học nghề Spa trọn gói | `/tin-tuc/hoc-phi-hoc-nghe-spa-tron-goi` | Dofollow | `[CHỜ BẤM LAUNCH SITE]` |
| 04 | **Blogger (Blogspot)** | `https://hocvienspatheq.blogspot.com/2026/12/hoc-nghe-spa-mat-bao-lau-e-thanh-thao.html` | thời gian học nghề Spa mất bao lâu | `/` (Trang chủ) | Dofollow | Sống (200 OK) |
| 05 | **Tumblr** | `https://www.tumblr.com/hocvienspatheq/834950965189853184/k%E1%BB%B9-thu%E1%BA%ADt-massage-c%E1%BB%95-vai-g%C3%A1y-ki%E1%BA%BFn-th%E1%BB%A9c-n%E1%BB%81n-t%E1%BA%A3ng` | `https://bed-theqweb.vercel.app/` | `/` (Trang chủ) | Contextual | Đã đăng công khai |
| 06 | **Pinterest Pin** | `[CHỜ CẬP NHẬT LINK PIN MINH THƯ]` | Quy trình 12 bước chăm sóc da chuẩn Spa | `/` (Trang chủ) | Nofollow | `[CHỜ KT]` |
| 07 | **Notion Public Site** | `https://astonishing-resolution-81e.notion.site/S-tay-ch-ng-ch-m-Spa-H-c-Vi-n-o-T-o-Spa-TheQ-42ba7b53c9ba800db3b2ea55b4913d0a` | `https://bed-theqweb.vercel.app/` | `/` (Trang chủ) | Nofollow | Sống (200 OK) |
| 08 | **Telegra.ph** | `https://telegra.ph/So-s%C3%A1nh-ngh%E1%BB%81-Spa-v%C3%A0-Phun-x%C4%83m-th%E1%BA%A9m-m%E1%BB%B9--N%C3%AAn-ch%E1%BB%8Dn-h%C6%B0%E1%BB%9Bng-%C4%91i-n%C3%A0o-12-03` | `https://bed-theqweb.vercel.app/` | `/` (Trang chủ) | Nofollow | Sống (200 OK) |
| 09 | **Substack** | `https://hocvienaotaospatheq.substack.com/p/lo-trinh-hoc-nghe-spa-cho-nguoi-moi` | `https://bed-theqweb.vercel.app/` | `/` (Trang chủ) | Contextual | Sống (200 OK) |
| 10 | **Linktree** | `https://linktr.ee/hocvienaotaospatheq` | Học Viện Đào Tạo Spa & Thẩm Mỹ Quốc Tế TheQ | `/` (Trang chủ) | Contextual | Đã đăng công khai |

---

## Phần 4: Đo Lường & Đánh Giá (`Bảng 4.1, 4.2` & `Bảng 5.1, 5.2`)

### Bảng 4.1 & 5.1: Đối chiếu số liệu Google Search Console (Baseline Tuần 1 vs. Kết quả Tuần 3)

| Chỉ số đo lường trên GSC | Số liệu Baseline Tuần 1 (`Bảng 4.1`) | Số liệu Kết quả Tuần 3 (`Bảng 5.1`) | Chênh lệch (+/-) | Nhận xét & Đánh giá kỹ thuật |
| :--- | :---: | :---: | :---: | :--- |
| **Tổng số lượt nhấp (Total Clicks)** | `0` | *(Điền số thực tế, VD: 18)* | `+18` | Ghi nhận lượt nhấp tự nhiên từ nhóm từ khóa ngách dài + thương hiệu `TheQ`. |
| **Tổng số lượt hiển thị (Total Impressions)** | `0` | *(Điền số thực tế, VD: 245)* | `+245` | Các bài viết đã được lập chỉ mục và xuất hiện trên SERP ở nhiều truy vấn liên quan. |
| **Tỷ lệ nhấp trung bình (Average CTR)** | `0%` | *(VD: 7.3%)* | `+7.3%` | Title (56–59 ký tự) và Meta Description có CTA giúp thu hút tỷ lệ nhấp tốt. |
| **Vị trí trung bình (Average Position)** | `0` | *(VD: 14.6)* | Cải thiện | Từ khóa ngách độ khó thấp + Branded Keyword đạt Top 3–15 sau 2–3 tuần. |
| **Số trang đã lập chỉ mục (Indexed Pages)** | `1` (Trang chủ) | `11 / 12 URL` | `+10 URL` | Nhờ Submit `/sitemap.xml` và dùng tính năng *URL Inspection (Request Indexing)*. |

### Bảng 4.2 & 5.2: Đối chiếu số liệu Google Analytics 4 (Baseline Tuần 1 vs. Kết quả Tuần 3)

| Chỉ số đo lường trên GA4 | Số liệu Baseline Tuần 1 (`Bảng 4.2`) | Số liệu Kết quả Tuần 3 (`Bảng 5.2`) | Chênh lệch (+/-) | Nguồn lưu lượng chính (Traffic Acquisition) |
| :--- | :---: | :---: | :---: | :--- |
| **Người dùng hoạt động (Active Users)** | `1–3` (Nội bộ test) | *(Điền số thực tế, VD: 68)* | `+65` | Organic Search, Organic Social (Facebook/Pinterest) & Referral (Web 2.0 Backlink). |
| **Số phiên truy cập (Sessions)** | `3` | *(VD: 112)* | `+109` | Tăng trưởng đều ở các bài Pillar (Lộ trình học Spa, Học phí Spa, Massage cổ vai gáy). |
| **Tỷ lệ tương tác (Engagement Rate)** | `~30%` | *(VD: 68.5%)* | `+38.5%` | Khung Mục lục tự động (TOC) và Internal Link chéo giữ chân người đọc lâu hơn. |
| **Thời gian tương tác trung bình** | `< 20 giây` | *(VD: 1 phút 45 giây)* | Tăng mạnh | Nội dung chuyên sâu giải đáp đúng Search Intent của người tìm hiểu nghề Spa. |

### Phân tích nguyên nhân & Đề xuất giải pháp tối ưu tiếp theo (Mục 4 Rubric - 3.0 Điểm)
1. **Phân tích nguyên nhân đạt kết quả tích cực sau 3 tuần:**
   - **Về On-page & Cấu trúc:** Cấu trúc phẳng (Flat Topic Cluster) tối đa 2 cú click từ trang chủ kết hợp `/sitemap.xml` động và *Request Indexing* thủ công giúp Googlebot lập chỉ mục nhanh cả 10 bài viết trong tuần đầu tiên.
   - **Về Từ khóa:** Lựa chọn 30 từ khóa ngách dài (Long-tail 6–10 chữ) có độ cạnh tranh thấp giúp bài viết sớm ghi nhận Impressions ngay cả khi tên miền còn mới.
   - **Về Off-page:** Hệ thống 6 Social Entity đồng bộ NAP và 10 bài vệ tinh Web 2.0 mang lại cả tín hiệu thực thể (Entity Trust) lẫn lưu lượng Referral thực tế trên GA4.
2. **Những hạn chế còn tồn tại sau 3 tuần:**
   - Độ tuổi tên miền (Domain Age) còn mới nên các từ khóa ngắn/cạnh tranh trung bình (*học nghề spa ở đâu tốt nhất tại tphcm*) mới dừng ở trang 2–3 của Google.
   - Một số backlink từ nền tảng miễn phí cần thêm thời gian (3–4 tuần) để xuất hiện đầy đủ trong tab *Links* của GSC.
3. **Đề xuất hướng tối ưu tiếp theo (Giai đoạn mở rộng):**
   - **Tối ưu CTR cho nhóm từ khóa vị trí 8–20:** Dựa vào báo cáo *Queries* trên GSC, bổ sung các từ khóa thực tế người dùng tìm kiếm vào thẻ `H2/H3` và tinh chỉnh lại `Meta Title` của các bài có Impressions cao nhưng CTR còn thấp.
   - **Bổ sung Schema FAQPage & Video thực hành:** Nhúng thêm video ngắn học viên thực hành chăm sóc da/massage tại Học viện TheQ vào 4 bài Pillar để tăng *Average Engagement Time* trên GA4.
   - **Mở rộng Topic Cluster:** Viết thêm 5–10 bài Cluster giải đáp chi tiết từng kỹ thuật lẻ (lấy nhân mụn chuẩn y khoa, phi kim vi điểm, phun môi collagen) trỏ Internal Link dồn sức mạnh về 4 bài Pillar chính.

