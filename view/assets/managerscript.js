function formValidateAdd(){
    let nameSpan=document.getElementById("productnamespan");
    let name=document.getElementById("productname").value;
    if(name === ""){
        nameSpan.innerText="Name is required";
        return false;
    }else{
        nameSpan.innerText="";
    }
    if((name.length<10)){
        nameSpan.innerText="Product Name should contain atleast 10 characters";
        return false;
    }else{
        nameSpan.innerText="";
    }

    let textarea=document.getElementById("addtextarea").value;
    let textareaSpan=document.getElementById("textareaspan");
    if(textarea === ""){
        textareaSpan.innerText="Description of the product is required";
        return false;
    }else{
        textareaSpan.innerText="";
    }
    if(textarea.length<50){
        textareaSpan.innerText="Product description should contain atleast 50 characters.";
        return false;
    }else{
        textareaSpan.innerText="";
    }

    let warranty=document.getElementById("warranty").value;
    let warrantySpan=document.getElementById("warrantyspan");
    if(warranty === ""){
        warrantySpan.innerText="Name is required";
        return false;
    }else{
        warrantySpan.innerText="";
    }
    if((warranty<0) || (warranty>60)){
        warrantySpan.innerText="Warranty should be from 0 to 60 months";
        return false;
    }else{
        warrantySpan.innerText="";
    }
    if(warranty<0){
        warrantySpan.innerText="Quantity must be positive numbers";
        return false;
    }else{
        warrantySpan.innerText="";
    }

    let category=document.getElementById("category").value;
    let categorySpan=document.getElementById("categoryspan");
    if(category === ""){
        categorySpan.innerText="Category is required";
        return false;
    }else{
        categorySpan.innerText="";
    }

    if(!(category === "Smartphone" || category === "Wearables" || category === "Laptop" || category === "Audio" || category === "Accessories")){
        categorySpan.innerText="Category must be in between Smartphone, Wearables, Laptop, Audio, Accessories";
        return false;
    }else{
        categorySpan.innerText="";
    }

    let price=document.getElementById("price").value;
    let priceSpan=document.getElementById("pricespan");
    if(price === ""){
        priceSpan.innerText="Price is required";
        return false;
    }else{
        priceSpan.innerText="";
    }
    if(price<0){
        priceSpan.innerText="Price must be positive numbers";
        return false;
    }else{
        priceSpan.innerText="";
    }

    let quantity=document.getElementById("stockquan").value;
    let quanSpan=document.getElementById("quantityspan");
    if(quantity === ""){
        quanSpan.innerText="Stock quantity is required";
        return false;
    }else{
        quanSpan.innerText="";
    }
    if(quantity<0){
        quanSpan.innerText="Quantity must be positive numbers";
        return false;
    }else{
        quanSpan.innerText="";
    }

    let brand=document.getElementById("brand").value;
    let brandSpan=document.getElementById("brandspan");
    if(brand === ""){
        brandSpan.innerText="Category is required";
        return false;
    }else{
        brandSpan.innerText="";
    }

    return true;
}

function formValidateManage(){
    let fname=document.getElementById("fname").value;
    let fnameSpan=document.getElementById("fnamespan");
    if(fname === ""){
        fnameSpan.innerText="Name is required";
        return false;
    }else{
        fnameSpan.innerText="";
    }
    if((fname.length<5) || (fname.length>50)){
        fnameSpan.innerText="Name should have atleast 5 and maximum 50 characters.";
        return false;
    }else{
        fnameSpan.innerText="";
    }

    let email=document.getElementById("email").value;
    let emailSpan=document.getElementById("emailspan");
    if(email === ""){
        emailSpan.innerText="Email is required";
        return false;
    }else{
        emailSpan.innerText="";
    }
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
        emailSpan.innerText="Enter a valid email";
        return false;
    }else{
        emailSpan.innerText="";
    }

    let phone=document.getElementById("phoneno").value;
    let phoneSpan=document.getElementById("phonespan");
    if(phone === ""){
        phoneSpan.innerText="Phone number is required";
        return false;
    }else{
        phoneSpan.innerText="";
    }
    if(!/^01[3-9][0-9]{8}$/.test(phone)){
        phoneSpan.innerText="Enter a valid phone number";
        return false;
    }else{
        phoneSpan.innerText="";
    }
    return true;
}

function formValidateLogin(){
    let email=document.getElementById("email").value;
    let emailSpan=document.getElementById("emailspan");
    if(email === ""){
        emailSpan.innerText="Email is required";
        return false;
    }else{
        emailSpan.innerText="";
    }
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
        emailSpan.innerText="Enter a valid email";
        return false;
    }else{
        emailSpan.innerText="";
    }

    let pass=document.getElementById("password").value;
    let passspan=document.getElementById("passwordspan");
    if(pass === ""){
        passspan.innerText="Password is required";
        return false;
    }else{
        passspan.innerText="";
    }

    return true;
}

function formValidateRegister(){
    let fname=document.getElementById("fname").value;
    let fnameSpan=document.getElementById("fnamespan");
    if((fname.length<5) || (fname.length>50)){
        fnameSpan.innerText="Name should have atleast 5 and maximum 50 characters.";
        return false;
    }else{
        fnameSpan.innerText="";
    }

    let email=document.getElementById("email").value;
    let emailSpan=document.getElementById("emailspan");
    if(email === ""){
        emailSpan.innerText="Email is required";
        return false;
    }else{
        emailSpan.innerText="";
    }
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
        emailSpan.innerText="Enter a valid email address";
        return false;
    }else{
        emailSpan.innerText="";
    }

    let phone=document.getElementById("phone").value;
    let phoneSpan=document.getElementById("phonespan");
    if(phone === ""){
        phoneSpan.innerText="Phone number is required";
        return false;
    }else{
        phoneSpan.innerText="";
    }
    if(!/^01[3-9][0-9]{8}$/.test(phone)){
        phoneSpan.innerText="Enter a valid phone number";
        return false;
    }else{
        phoneSpan.innerText="";
    }

    let pass=document.getElementById("password").value;
    let smallaphabet=false, capalphabet=false, number=false, special=false;

    for(let i=0; i<pass.length; i++){
        let c=pass.charAt(i);

        if(c>='a' && c<='z'){
            smallaphabet=true;
        }else if(c>='A' && c<='Z'){
            capalphabet=true;
        }else if(c>='0' && c<='9'){
            number=true;
        }else if(c=='@' || c=='#' || c=='&'){
            special=true;
        }
    }

    let strongpassSpan=document.getElementById("strongpassspan");
    if(!smallaphabet || !capalphabet || !number || !special){
        strongpassSpan.innerText="Password must contain small letters, capital letters, numbers and special characters (@ or # or &)";
        return false;
    }else{
        strongpassSpan.innerText="";
    }


    let conpass=document.getElementById("confirmpass").value;
    let passSpan=document.getElementById("passspan");
    if(pass !== conpass){
        passSpan.innerText="Passwords don't match";
        return false;
    }else{
        passSpan.innerText="";
    }

    return true;
}

function formValidateAddOrder(){
    let cname=document.getElementById("customername").value;
    let cnameSpan=document.getElementById("customernamespan");
    if(cname === ""){
        cnameSpan.innerText="Customer name is required";
        return false;
    }else{
        cnameSpan.innerText="";
    }
    if((cname.length<5) || (cname.length>50)){
        cnameSpan.innerText="Name should have atleast 5 and maximum 50 characters.";
        return false;
    }else{
        cnameSpan.innerText="";
    }

    let pname=document.getElementById("productname").value;
    let pnameSpan=document.getElementById("productnamespan");
    if(pname === ""){
        pnameSpan.innerText="Product name is required";
        return false;
    }else{
        pnameSpan.innerText="";
    }
    if(pname.length<10){
        pnameSpan.innerText="Product Name should contain atleast 10 characters";
        return false;
    }else{
        pnameSpan.innerText="";
    }

    let category=document.getElementById("category").value;
    let categorySpan=document.getElementById("categoryspan");
    if(category === ""){
        categorySpan.innerText="Category is required";
        return false;
    }else{
        categorySpan.innerText="";
    }
    if(!(category === "Smartphone" || category === "Wearables" || category === "Laptop" || category === "Audio" || category === "Accessories")){
        categorySpan.innerText="Category must be in between Smartphone, Wearables, Laptop, Audio, Accessories";
        return false;
    }else{
        categorySpan.innerText="";
    }

    let quantity=document.getElementById("stockquan").value;
    let quanSpan=document.getElementById("quantityspan");
    if(quantity === ""){
        quanSpan.innerText="Quantity is required";
        return false;
    }else{
        quanSpan.innerText="";
    }
    if(quantity<1){
        quanSpan.innerText="Quantity must be at least 1";
        return false;
    }else{
        quanSpan.innerText="";
    }

    let status=document.getElementById("orderstatus").value;
    let statusSpan=document.getElementById("orderstatusspan");
    if(status === ""){
        statusSpan.innerText="Status is required";
        return false;
    }else{
        statusSpan.innerText="";
    }

    let brand=document.getElementById("brand").value;
    let brandSpan=document.getElementById("brandspan");
    if(brand === ""){
        brandSpan.innerText="Brand is required";
        return false;
    }else{
        brandSpan.innerText="";
    }

    let price=document.getElementById("price").value;
    let priceSpan=document.getElementById("pricespan");
    if(price === ""){
        priceSpan.innerText="Price is required";
        return false;
    }else{
        priceSpan.innerText="";
    }
    if(price<=0){
        priceSpan.innerText="Price must be positive numbers";
        return false;
    }else{
        priceSpan.innerText="";
    }

    return true;
}