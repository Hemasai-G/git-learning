// console.log("hello")

// variables=3
// var ---> 
// let --->
// const -->fixed value
 //Redeclaration
//  var x=5;
//  var x=10;
//  console.log(x)

// let y=10;
// console.log(y)

// const z=10;
// console.log(z)

// const x=5;
// x=6
// console.log(x)

// console.log(a);
// var a=10;
// let a=prompt("Enter a number=")
// let b=prompt("enter a number=")
// let c=Number(a)+Number(b)
// console.log(c)

//your name
//welcome +your name
//your age
//conform your you name and age 

// let a=prompt("Enter your name:")
// alert("welcome "+a)
// let b=prompt("Enter your age:")
// alert("conform your "+a+" and "+b)

//comparasion operator:
// == ,>=,<=,!=,>,<, ===,!==
// console.log(Number(undefined))
//returns first false value,
//return last value if there is not false value
// console.log(10 && 80)
// console.log(100 && -32)

//or (||)
//display first true value
//last element if not
// console.log(0 || 0)

//nullish coalescing ??
//return first defined value
//if null/undefined available  otherwise it display second one
// console.log(null ?? undefined)
// let count=5
// ++count//
// count--//
// console.log(count)
//weight/height**2

//19 to 23 normal, thin less than 19, fat greater than 25
// let name1=prompt("what your name?");
// let w=+prompt("your weight is?");
// let h=+prompt("your height is cm?");

// let hm=h/100;
// let bmi=Number(w/(hm**2));
// if (bmi<19){
//     console.log("you are thin")
// }
// else if(bmi>=19 && bmi<=23){
//     console.log("you are normal");
// }
// else{
//     console.log("you are fat");
// }

let bmiForm=document.querySelector(".bmiform");
bmiForm.addEventListener("submit", function(e){
    e.preventDefault();
    const form=e.target;

    const name=form.querySelector('#name1').value;
    const weight=form.querySelector('#weight').value;
    const height=form.querySelector('#height').value;
    let hm=height/100;
let bmi=Number(weight/(hm**2));
if (bmi<19){
    console.log("you are thin")
    r="thin";
}
else if(bmi>=19 && bmi<=23){
    console.log("you are normal");
    r="normal";
}
else if (bmi>23){
    console.log("you are fat");
    r="fat";
}
form.querySelector("#result").textContent=`${name}, your are ${r}`;
});
document.querySelector("#result").addEventListener("click",function(e){
    bmiForm.querySelector("#name").value="";
    bmiForm.querySelector("#weight").value="";
    bmiForm.querySelector("#height").value="";
    bmiForm.querySelector("#result").textContent="";
});





















