@extends('common.main')
@section('content')
<div class="background-calc">
     <h1>CALCULATOR</h1>
</div> 
<div id = "inputFName" >
  <h1>INPUT FIRST NUMBER:</h1>
</div>
  <div class= "container">
    <div class="mb-3">
  <label for="formFile" class="form-label">Default file input example</label>
  <input class="form-control" type="file" id="formFile">
</div>
<div class="mb-3">
  <label for="formFileMultiple" class="form-label">Multiple files input example</label>
  <input class="form-control" type="file" id="formFileMultiple" multiple>
</div>
<div class="mb-3">
  <label for="formFileDisabled" class="form-label">Disabled file input example</label>
  <input class="form-control" type="file" id="formFileDisabled" disabled>
</div>
<div class="mb-3">
  <label for="formFileSm" class="form-label">Small file input example</label>
  <input class="form-control form-control-sm" id="formFileSm" type="file">
</div>
<div>
  <label for="formFileLg" class="form-label">Large file input example</label>
  <input class="form-control form-control-lg" id="formFileLg" type="file">
</div>
    <h1>PRODUCT: {{ $product }}</h1>
    <h1>QUOTIENT: {{ $quotient }}</h1>
    <h1>DIFFERENCE: {{ $difference }}</h1>
    <h1>SUM: {{ $sum }}</h1>
</div>

<div class="background-calc">
   <input type="text" id="inputFName">
     <h1>THANK YOU FOR USING THIS CALCULATOR</h1>
    </input>
</div>

    <div class="g-button">
      <input type="button" id="">
    </div>

</div>
</div>


  <div class="container border" >
    <div class = "row" >
      <div class = "col-lg-6 border"> col 6 </div>
       <div class = "col-lg-6 border"> col 6 </div>
       <div class = "col-lg-6 border"> col 6 </div>
    </div>

    <div class = "row" >
      <div class = "col-lg-4 col-md-6 col-sm-12"> 
        <label for="formFileMultiple" class="form-label">Multiple files input example</label>
        <input class="form-control" type="file" id="formFileMultiple" multiple>
      </div>
       <div class = "col-lg-4 col-md-6 col-sm-12"> 
        <label for="formFileMultiple" class="form-label">Multiple files input example</label>
        <input class="form-control" type="file" id="formFileMultiple" multiple>
       </div>
       <div class = "col-lg-4 col-md-6 col-sm-12">
        <label for="formFileMultiple" class="form-label">Multiple files input example</label>
        <input class="form-control" type="file" id="formFileMultiple" multiple>
       </div>
    </div>
  </div>
 
</body>
<style> 
  .background-calc{
     background-color: black;
     font-weight: 25px;
  }

  #inputFName{
    font-size: 20px;
    background-color: orange;
  }

  .background-calc .g-button{
     background-color: green;
  }

  div{
    border-width: 10px;
    border-color: black;
    border-style: solid;
  }

  .container{
   padding: 0px;
   margin: 0px;
  }
</style>    
</html>
@endsection