const nameInput = document.getElementById("name");
const companyNameInput = document.getElementById("companyName");
const emailInput = document.getElementById("email");
const ageInput = document.getElementById("age");
const messageInput = document.getElementById("message");



function checkForm(){

    if (
        nameInput.value.trim() === "" ||
        companyNameInput.value.trim() === "" ||
        emailInput.value.trim() === "" ||
        ageInput.value.trim() === "" ||
        messageInput.value.trim() === ""
    ){
        alert("必須項目が未入力です。入力内容をご確認ください。");
        return false;
    }

const confirmMessage = `下記の内容を本当に送信しますか？
お名前➡ ${nameInput.value}
会社名➡ ${companyNameInput.value}
メールアドレス➡ ${emailInput.value}
年齢➡ ${ageInput.value}
お問い合わせ内容➡ ${messageInput.value}`;

    if (!confirm(confirmMessage)){
        alert('キャンセルされました');
        return false;
    }

    return true;

}

function changeColor (){
    var colors =['blue', 'red', 'yellow', 'gray'];
    var clickCount = 0;
    const  footer = document.querySelector('#footer');
    const footerButton = document.querySelector("#changeButton");
    footerButton.addEventListener('click', function () {
        footer.style.backgroundColor = colors[clickCount];
        clickCount = (clickCount + 1) % colors.length;
    });
}

changeColor();


