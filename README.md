# 🔐 Family FileLocker (Digital Vault)

**Family FileLocker** ek secure, web-based digital locker platform hai jo aapki family ke sensitive documents, images, aur PDFs ko surakshet rakhne ke liye banaya gaya hai. Ye project free hosting platforms (jaise InfinityFree) par bhi data ko leak hone se bachane ke liye **Zero-Trust aur Advanced Encryption** concepts ka istemal karta hai.

---

## 🚀 Key Features

* **Advanced Data Encryption (AES-256-CBC):** Server par upload hone wali har ek file (Images/PDFs) पूरी तरह se encrypt ho jati hai. Agar koi server ka direct access (FTP/File Manager) le bhi le, toh use sirf binary garbage data dikhega.
* **Secure Password Hashing:** Users aur Admin ke passwords ko `BCrypt` (`password_hash()`) ke zariye secure kiya gaya hai, jisse database leak hone par bhi passwords 100% safe rehte hain.
* **Role-Based Access Control (RBAC):**
  * **Head (Admin):** Puri family ke uploaded documents ko overview aur manage kar sakta hai.
  * **Member (User):** Sirf apne personal documents ko upload, view aur download kar sakta hai.
* **Filename Obfuscation:** Upload hote hi file ka asli naam badal kar ek unique random MD5 hash (`.dat` extension ke saath) mein badal diya jata hai, taaki file ki pehchan chhupi rahe.
* **Direct Access Protection (`.htaccess`):** Sabhi uploaded files ek protected folder mein jati hain jahan public URL se direct download block kiya gaya hai. Files sirf tabhi accessible hoti hain jab user authenticated ho.
* **Dynamic Decryption & Streaming (`view.php`):** Files ko server par hamesha locked rakha jata hai. Jab valid user 'View' ya 'Download' par click karta hai, tabhi PHP use temporary memory mein decrypt karke stream karta hai.

---

## 🛠️ Tech Stack Used

* **Backend:** PHP (With OpenSSL Library)
* **Database:** MySQLi / PDO
* **Frontend:** HTML5, Tailwind CSS, FontAwesome Icons
* **Security Protocols:** AES-256-CBC Encryption, BCrypt Hashing, `.htaccess` Directory Protection

---

## 📐 How the Security Architecture Works

1. **Upload Phase:** User File Select karta hai &rarr; PHP use Read karta hai &rarr; `openssl_encrypt()` se file secure hoti hai &rarr; Random Hash Name ke saath `/uploads` mein save ho jati hai.
2. **Storage Phase:** Server ya Database Admin ko asli file ya password kabhi nahi dikhta. Everything is encrypted.
3. **Delivery Phase:** Authorized User login karta hai &rarr; `view.php` request ko validate karta hai &rarr; File memory mein decrypt hoti hai aur direct browser mein stream ho jati hai bina server par asli file expose kiye.
