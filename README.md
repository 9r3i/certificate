# certificate
Certificate builder, help you generate certificate with your own configuration. Easy to use and no *access_token* needed.

## ---
[![Author](https://img.shields.io/badge/author-9r3i-lightgrey.svg)](https://github.com/9r3i)
[![License](https://img.shields.io/github/license/9r3i/mia.svg)](https://github.com/9r3i/mia/blob/master/LICENSE)
[![Release](https://img.shields.io/github/release/9r3i/certificate.svg)](https://github.com/9r3i/certificate/releases)
[![Issues](https://img.shields.io/github/issues/9r3i/certificate.svg)](https://github.com/9r3i/certificate/issues)
[![Donate](https://img.shields.io/badge/donate-paypal-yellow.svg)](https://paypal.me/9r3i)

[![9r3i Visitors](https://views-olive.vercel.app/?user=9r3i-certificate&color=51,119,187&register=github.com/9r3i/views/tree/master)](https://github.com/9r3i/certificate)

[![Since](https://img.shields.io/badge/Since-December_21st_2026-orange.svg)](https://github.com/9r3i/certificate)


# Result
Output result is ```image``` or ```text```
- ```image``` is binary image with header type ```image/jpeg```
- ```text``` is text image data base64 with prefix ```data:image/jpeg;base64,``` --> this one made is to make developers easier to save on Firebase or NoSQL database.

## Sample output
![Sample](https://certificate-base.vercel.app/?generate=image&client_name=Abu%20Ayyub%20Al%20Anshary)


# Usage
Start the server locally
```shell
cd path/to/certificate
php -S 127.0.0.1:9307 api/index.php
```
All is using *GET* method
```
GET /?generate=[image|text]&client_name=<name>
```
or using *javascript*
```js
let img=new Image;
img.src='http://127.0.0.1:9307/?generate=image&client_name='
  +encodeURIComponent('Abu Ayyub Al Anshary');
document.body.innerHTML='';
document.body.append(img);
```
or using *fetch* to get ```text``` output
```js
async function certificateFetch(host='',data={}){
  let params=new URLSearchParams(data),
  search=params.toString(),
  url=host+'?'+search,
  res=await fetch(url).then(r=>r.text()).catch(e=>null);
  return res;
}
(async function(){
  document.body.innerHTML='Loading...';
  let res=await certificateFetch('http://127.0.0.1:9307/',{
    generate:'text',
    client_name:'Abu Ayyub Al Anshary',
  }),
  img=new Image;
  img.src=res;
  document.body.innerHTML='';
  document.body.append(img);
})();
```


# Host: vercel.app
Host i deployed to ```https://certificate-base.vercel.app/```, using HTML
```html
<img src="https://certificate-base.vercel.app/?generate=image&client_name=Abu%20Ayyub%20Al%20Anshary" />
```
or using *javascript*
```js
let img=new Image,
host='https://certificate-base.vercel.app/';
img.src=host+'?generate=image&client_name='
  +encodeURIComponent('Abu Ayyub Al Anshary');
document.body.innerHTML='';
document.body.append(img);
```
or using *fetch* to get ```text``` output
```js
async function certificateFetch(host='',data={}){
  let params=new URLSearchParams(data),
  search=params.toString(),
  url=host+'?'+search,
  res=await fetch(url).then(r=>r.text()).catch(e=>null);
  return res;
}
(async function(){
  document.body.innerHTML='Loading...';
  let host='https://certificate-base.vercel.app/',
  res=await certificateFetch(host,{
    generate:'text',
    client_name:'Abu Ayyub Al Anshary',
  }),
  img=new Image;
  img.src=res;
  document.body.innerHTML='';
  document.body.append(img);
})();
```


# Parameters
- **generate** ```string``` of initial wotk, to tell the server to generate with only two output types, *image* or *text* (REQUIRED)
- **timezone** ```string``` of timezone, default: *Asia/Jakarta*
- **client_name** ```string``` of the certified people, default: *John McClane*
- **serial** ```string``` of certificate serial number on the very bottom right, default: *HCI/CPHRM/DEC-2026/20040404* (auto-generate month, year, and the last 8 digits)
- **date** ```string``` of signed date, default: *Jakarta, December 21st 2026* (auto-generate month, year and date)
- **trainer** ```string``` of trainer name who gives the sign, default: *Jack Alenzo*
- **position** ```string``` of trainer position on the company, default: *CEO of PT. Human Capital International*
- **topic** ```string``` of topic, default: *Certified Professional Human Resource Management*
- **certify** ```string``` of certificate header, default: *This is to certify that*
- **complete** ```string``` of topic prefix of completion, default: *Has successfully completed the program of*
- **witness** ```string``` of completion suffix, default: *In witness there of the following have affixed their signatures and PT. Human Capital International official mark.*
- **withScore** ```bool``` of adding score or not, default: *false*
- **grade** ```string``` of grade, default: *S*
- **score** ```int``` of score, default: *100*
- **logo** ```string``` of company logo image, default: *default/_logo.png*
- **sign** ```string of trainer sign image, default: *default/_sign.png*
- **stamp** ```string``` of company stample or mark image, default: *default/_stamp.png*
- **withWatermark** ```bool``` of adding watermark image or not, default: *false*
- **watermark** ```string``` of company watermark image, default: *default/_watermark.png*
- **board** ```string``` of score board image, default: *default/_board.png*
- **blank** ```string``` of certificate base layer image, default: *default/_blank.jpg* (MUST BE ```jpg``` format)


# Closing
Thats all there is to it, alhamdulillaah...


