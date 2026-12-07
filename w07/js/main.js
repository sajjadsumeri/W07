
// 1) نمسك العناصر من الصفحة

const form       = document.querySelector("form");
const nameInput  = document.querySelector("#name");
const emailInput = document.querySelector("#email");
const msg        = document.querySelector("#msg");

// للتأكد إن الربط شغّال — تشوفها بالـ Console
console.log("ok");


// 2) نستمع لحظة إرسال النموذج

form.addEventListener("submit", function (e) {

    // منع إعادة تحميل الصفحة — بدونها الرسالة تختفي فوراً
    e.preventDefault();

    // 3) التحقق من الحقول
 

    // الحالة 1: الاسم فارغ (نستخدم trim عشان نحذف المسافات)
    if (nameInput.value.trim() === "") {
        msg.style.color = "red";
        msg.textContent = "الاسم مطلوب";
    }

    // الحالة 2: البريد ما يحتوي على @
    else if (emailInput.value.includes("@") === false) {
        msg.style.color = "red";
        msg.textContent = "البريد الإلكتروني غير صحيح";
    }

    // الحالة 3: كل شي صحيح
    else {
        msg.style.color = "green";
        msg.textContent = "تم التسجيل، أهلاً " + nameInput.value;
    }
});