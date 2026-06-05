## Jobsheet 16
Muhammad Zuhdi Yudadharma <br>
244107020017 <br>
TI - 2F

## JOBSHEET – RESTful API

## langkah-langkah

1. buat proyek baru PWL-11<br>
![alt text](imgjobhseet/api1.png)

2. Tambahkan package laravel sanctum<br>
![alt text](imgjobhseet/api2.png)

3. konfigurasi sanctum sesuai kebutuhan dan juga digunakan untuk
mendapatkan skema migration.<br>
![alt text](imgjobhseet/api3.png)

4. Sisipkan trait HasApiTokens ke dalam fileUser.php<br>
![alt text](imgjobhseet/api4.png)

5. buat database<br>
![alt text](imgjobhseet/api5.png)

6. tambahkan trait ApiResponse.php<br>
![alt text](imgjobhseet/api6.png)

7. Selain itu buatlah juga custom request untuk menangani request spesifik terhadap API.<br>
![alt text](imgjobhseet/api7.png)

8. class ApiRequest diganti menjadi abstract class ApiRequest<br>
![alt text](imgjobhseet/api8.png)

9. Buat controller dan Tambahkan Trait ApiResponse ke dalam Api/AuthController<br>
![alt text](imgjobhseet/api9.png)
![alt text](imgjobhseet/api10.png)

10. Buatlah custom request dan beri nama dengan RegisterRequest dan ubah parent class menjadi ApiRequest.<br>
![alt text](imgjobhseet/api11.png)
![alt text](imgjobhseet/api12.png)

11. Tambahkan function register dengan parameter RegisterRequest pada Api/AuthController.<Br>
![alt text](imgjobhseet/api13.png)

12. buatlah custom request dengan nama LoginRequest dan Modifikasi isi dari LoginRequest.php<br>
![alt text](imgjobhseet/api14.png)
![alt text](imgjobhseet/api15.png)

13. Letakkan function login berikut pada file Api/AuthController.php <br>
![alt text](imgjobhseet/api16.png)

14. file routes/api.php dan tambahkan route baru untuk register dan juga login.<br>
![alt text](imgjobhseet/api17.png)

15. ubah semua path {{baseurl}} menjadi path server development<br>
![alt text](imgjobhseet/api18.png)

16. pada header di menu Authorization pada postman dengan format Authorization: bearer <br>
![alt text](imgjobhseet/api19.png)

17. tambahkan fungsi untuk menghapus token sebagai implementasi fitur logout<br>
![alt text](imgjobhseet/api20.png)

18. Tambahkan route pada routes/api.php untuk endpoint logout.<br>
![alt text](imgjobhseet/api21.png)

19. mendapatkan balasan pesan “Tokens revoked” berarti anda telah berhasil<br>
![alt text](imgjobhseet/api22.png)

20