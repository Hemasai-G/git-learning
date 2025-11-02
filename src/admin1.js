// and ( && )
// return first false value
//if it not there any false value it display last element
// console.log(20 && 0);

// const { noConflict, Callbacks } = require("jquery")

// const { useActionState } = require("react");

// // or ( || )

// // return first true value
// //return last element if not found

// let result=false||70;
// console.log(result)

//nullish  coalescing: ??
//return first defined value
//return first operand value if it not null/ undefined, or second operator value
// console.log(0??10);
// console.log(false??20);
// console.log(5??20);
// console.log(null??20);//20
// console.log(undefined??10);//10
// console.log(null ?? undefined);//undefined
// console.log(undefined ?? null);//null



// let a=true;
// let b=false;
// let c=false;
// if ((a||b) && !c){
//     console.log("you are eligible");
// }
// else{
//     console.log("not eligible");
// }


// let x=5, y=10;
// console.log(`hello this values are ${x},${y}`);
// console.log('hello this values are ${x},${y}');

// let result=0;
// h=+prompt("what is your age:");
// welcomemsg("harshitha",h);


// k=+prompt("what is your age:");
// welcomemsg("krupasri",k);

// j=+prompt("what is your age:");
// welcomemsg("jyothika",j);
// // var welcomemsg= function(){
// // console.log(`thank you your answering`);
// // console.log('welcome');
// // }
// function welcomemsg(name, age){
//     console.log(`${name} age is : ${age}`);
//     result+=age;
//     if(age>18){
//         console.log(`${name},you are eligible for DL`);
//     }
//     else{
//         console.log(`you have to wait still ${18-age} year more`);
//     }

// console.log(`thank you your answering`);
// console.log('welcome');
// }
// console.log(` total age is: ${result}`);

// // if age is greater than 18 display eligible for DL
// //if age is less than 18 
// let a = +prompt("Enter first number: ");
// let b = +prompt("Enter second number: ");

// greater(a, b);

// function greater(a, b) {
//     if (a > b) {
//         console.log("a is greater");
//     } else if (a < b) {
//         console.log("b is greater");
//     } else {
//         console.log("Both are equal");
//     }
// }
//square-->n*n cube-->n*n*n 
// function calculation(hy){

//     function square(n){
//         return n*n;
//     }
//     function cube(n){
//         return n*n*n;
//     }
//     return {
//         square:square(hy),
//         cube:cube(hy)
//     }
// }
// console.log(calculation(3));

// let globalvar="this is global";
// function outer(){
//     let outer="this is outer";
//     function inner(){
//         let innervar="inner var"
//         console.log(innervar);
//         console.log(outer);
//         console.log(globalvar);
//     }
//     inner();
// }
// outer();

// let name="krupa";
// let phone=437983845;
// let address="nellore ap";
// console.log(name);
// console.log(phone);
// console.log(address);

// let student1={
//     name:"krupa",
//     phone:848383983,
//     address:"nellore ap",
// };

//object literal syntax

//object: state and behavior

// state: properties
// behavior:Action

// class book{
//     static author="jyothika";
//     constructor(title, price, pages){
//          this.title =title;
//          this.price=price;
//          this.pages=pages;
//     }
// }
// let book1 =new book("javascript",300,29);
// let book2=new book('python',500,200);
// let book3=new book('java',500,300);
// console.log(book1.title,book1.price);
// console.log(book.author);
// console.log(book2)


// class student{
//     constructor(name, age, rollno){
//         this.name;
//         this.age;
//         this.rollno;
//     }
// }
// let student1=new student("harshitha",40,481);





// let student={
//     name:"krupa",
//     phone:848383983,
//     address:"nellore ap",
// };
// console.log(student.name);
// console.log(student.address);

// if (student.name==undefined){
//     console.log(`sorry we dont have information`);

// }
// else{
//     console.log(student.name);
// }

// console.log(`$my name is ${student.name}. and mobile number is ${student.phon}`);


// let name="krupa";
// console.log("heloooo");
// function wish(){
//     console.log("hello");
// }
// wish();
// string 
//value = String, Number, boolean, null , undefined, bigint, function, array , objects;
// let student={    
//     name:"krupa",
//     phone:848383983,
//     address:"nellore ap",
// };
// let student={
//  name:"krupa",
//     phone:848383983,
//     address:"nellore ap",
//     wish: function(){
//         console.log("how are you");
//         console.log('em doing');
//     }
// };

// console.log(student);
// console.log(student.name);
// console.log(student.wish);

// delete student.name;
// console.log(student);


// let student={    
//     name:"krupa",
//     phone:848383983,
//     address:"nellore ap",
// };
// console.log(student);

// let student2=student;

// console.log(student2);
// student2.name="jyothika";
// console.log(student)
// console.log(student2)
// let a=10;
// let b=10.0;
// console.log(a===b);

// let obj1={
//     name:"hello",
// }
// let obj2={
//     name:"hello",
// }
// let obj3=obj1;
// console.log(obj1===obj3);

// //copy:
// let student={    
//     name:"krupa",
//     phone:848383983,
//     address:"nellore ap",
// };
// console.log(student);
// let student2=Object.assign({},student);

// console.log(student);
// console.log(student2);

// student2.name="jyothika";
// console.log(student)
// console.log(student2)

// //spread


// let student={    
//     name:"krupa",
//     phone:848383983,
//     address:"nellore ap",
// };
// console.log(student);
// let student2={...student};

// console.log(student);
// console.log(student2);

// student2.name="jyothika";
// console.log(student)
// console.log(student2)

//merging of two objects

// const obj1={a:1,b:2};
// const obj2={b:3,c:4};
// const obj3=Object.assign({}, obj1,obj2);
// console.log(obj3);


// const obj1={a:1,b:2};
// const obj2={b:3,c:4};
// const obj3={...obj1,...obj2};
// console.log(obj3);


// const a={a:1};
// Object.assign(a,{b:2},{c:3});
// console.log(a)

// let student={    
//     name:"krupa",
//     phone:848383983,
//     address:"muthukur, Nellore",
// };


// let student={    
//     name:"krupa",
//     phone:848383983,
//     address:{
//     city:"muthuku",
// district:"Nellore"},
// wish:function(){
//     console.log("");
// }
// };
// console.log(student.name);
// console.log(student.address.city)

// let f=['a','b','c'];
// console.log(f[2]);

// object: student
// name:
// age:
// class lr : yes or no
// games are played: chess, carroms

// statistics:

// matches:100
// score:50

// wish:

// my name is "", and my age is ""




// object : Callc

// add:function(a,b){
//     return a+b
// }




// console.log(callc.add(10,20));
// console.log(callc.sub(50,20))


// let a="10.1";
// let b="10.0";
// console.log(a===b);


//keys , values, entries

// const u={
//     name:"hello",
//     age:23,
//     country:"india"
// }

// const k=Object.keys(u);
// console.log(k)
// const v=Object.values(u);
// console.log(v)
// const e=Object.entries(u);
// console.log(e)



// //property flags, 

// Modes:
// non  strict
// "use strict"
// "use strict"
// let x=10
// console.log(x);

// "use strict"
// u={
//     name:"hello",
//     age:23,
//     country:"india"
// }

// const k=Object.keys(u);
// console.log(k)
// const v=Object.values(u);
// console.log(v)
// const e=Object.entries(u);
// console.log(e)



// const u={
//     name:"hello",
//     age:23,
//     country:"india"
// }

// console.log(Object.getOwnPropertyDescriptor(u, "name"));
// console.log(Object.getOwnPropertyDescriptor(u, "age"));
// console.log(Object.getOwnPropertyDescriptor(u, "country"));
// console.log(Object.keys(u));
// Object.defineProperty(u,"name,",{
// enumerable:false,
// writable:false,
// });
// console.log(Object.keys(u));
// console.log(Object.getOwnPropertyDescriptor(u, "name"));
// const k=Object.keys(u);
// console.log(k)
// const v=Object.values(u);
// console.log(v)
// const e=Object.entries(u);
// console.log(e)

//writable: propery value can be changes
// enumerable: it wont work in the looping statements when it is false

// configurable:false: modify, add, remove, update

//freeze, seal , preventExtensions

// const student={
//  name: "hello",
//  age:30
// }
// console.log(student)


//arrays:

//array literals

// console.log(typeof friends)
// console.log(friends.length)
// console.log(friends[friends.length-1])
// console.log(friends.at(-1))
// console.log(friends.at(-2))
// console.log(friends.at(-3))
// console.log(friends)

// friends[0]="kothi";
// console.log(friends)

// friends[20]="kappa";
// console.log(friends)

// const friends1=friends;
// console.log(friends1)
// console.log(friends)
// friends1[0]="hello";
// console.log(friends);
// console.log(friends1);

// const a1=[];
// const a2=a1
// console.log({}=={});

// array constructor

// let friends=['harshitha','jyothika','krupa sri'];
// friends.unshift("hello")
// console.log(friends)

// let n=[10,20,30];
// for(let i=0; i<n.length; i++){
//     console.log(n[i]);
// }

// let a=[10,20,30,40,50,60];
// let sum=0;//0    10     
// for(let n of a){
//     sum+=n;   
//      //sum=sum+n   0+10
// }
// console.log(sum);

// let a=[100,1,-11,22,98,81]
// let largest=a[0];
// for(let i=1; i<a.length;i++){
//      if(a[i]>largest){
//         largest=a[i];
//      }
// }
// console.log(largest);

// let a=[5,3,1,19,23];
// a.sort((a,b)=>a-b);
// console.log(a)

// let a=[1,2];
// let b=[3,4];
// let c=b.concat(a);
// // console.log(c)

// let a=[100,1,-11,22,98,81]
// let largest=Math.max(...a);
// console.log(largest)


// let n = 5;
// for (let i = 1; i <= n; i++) {
//     document.writeln("* ".repeat(n) + "<br>");
// }

let n = 6;
for (let i = 1; i <= n; i++) {
    let s = " ".repeat(n - i);
    if (i == 1) {
        console.log(s + "*");
    }
    else {
        console.log(s + "*" + " ".repeat(2 * i - 3) + "*");
    }
}
for (let i = n - 1; i >= 1; i--) {
    let s = " ".repeat(n - i);
    if (i == 1) {
        console.log(s + "*");
    }
    else {
        console.log(s + "*" + " ".repeat(2 * i - 3) + "*");
    }
}

