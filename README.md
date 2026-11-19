# 烘焙用品購物網站

這是一個以 PHP 與 MySQL 建置的烘焙用品購物網站作品，提供商品瀏覽、購物車、會員登入與收藏等基本購物功能，也包含公告頁面及管理介面。

本專案作為求職作品集展示，重點在呈現網站功能與程式架構。目前仍在開發與整理階段，功能可能有尚未發現的錯誤；測試與資訊安全防護也尚未完整，請勿直接用於正式營運或存放真實個人資料。

## 功能

- 商品列表、分類瀏覽、搜尋、排序與商品詳細頁
- 購物車與收藏商品
- 會員註冊、登入及會員資料頁面
- 公告列表與公告內容頁
- 管理者登入及系統管理介面

會員、商品與公告管理功能仍在開發中。訂單功能尚未完成，未來預計新增。

## 使用技術

- PHP
- MySQL，使用 `mysqli` 連線
- JavaScript、HTML、CSS
- Bootstrap 5
- Composer 套件：`fukuball/jieba-php`
- Apache URL Rewrite

## 本機執行

目前專案以 XAMPP 作為本機開發環境。PHP、MySQL 與 XAMPP 的實際版本尚未整理，執行前請確認環境有安裝 PHP MySQLi 擴充功能，並啟用 Apache 的 `mod_rewrite`。

1. 將專案放入 XAMPP 的 `htdocs` 目錄，例如 `C:\xampp\htdocs\myShop`。
2. 啟動 Apache 與 MySQL。
3. 使用 phpMyAdmin 或 MySQL 工具匯入專案根目錄的 `database.sql`。此檔會建立 `shop_info` 資料庫及所需資料表。
4. 在專案根目錄執行 Composer 安裝套件：

   ```bash
   composer install
   ```

5. 確認 `app/core/Database.php` 的 MySQL 主機、帳號、密碼、資料庫名稱與連接埠符合本機設定。網站基礎網址則設定於 `app/config/app.php` 的 `BASE_URL`。
6. 依 Apache 設定將網站請求導向 `public/index.php`，並確認 URL Rewrite 規則可讀取。完成後以瀏覽器開啟與 `BASE_URL` 相符的本機網址。

> 目前資料庫連線、基礎網址、圖片儲存路徑與管理者登入設定仍有部分寫在 PHP 程式中。請依自己的環境調整；不要將真實密碼、正式環境設定或個人資料提交到 GitHub。設定外部化與安裝流程仍可再改善。

## 專案結構

```text
app/                 應用程式設定、控制器、核心、模型、Repository 與服務
bootstrap/           啟動流程相關設定
public/              網站入口與公開靜態資源（CSS、JavaScript、圖片）
resource/view/       PHP 頁面與共用元件
database.sql         資料庫結構與初始資料
storage/             執行期間產生的檔案
tests/               開發中的測試與檢視檔案
```

## 開發狀態與限制

- 專案目前以本機功能展示為主，尚未部署公開網站。
- 系統管理功能仍在開發中，訂單功能尚未實作。
- 自動化測試、錯誤處理與資安檢查尚未完整，可能存在錯誤或安全風險。
- 專案依賴本機 Apache、PHP、MySQL 設定；環境設定與安裝流程未完全自動化。

## 後續規劃

- 完成會員、商品與公告管理功能
- 規劃並實作訂單流程
- 整理執行環境設定與安裝步驟
- 補充測試、錯誤處理及資安防護
