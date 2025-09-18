 <div class="flex overflow-x-auto border-b border-gray-200 no-scrollbar">
     <button
         class="tab-button flex-1 p-2 text-center font-medium text-blue-600 bg-blue-50 border-b-2 border-blue-600 focus:outline-none"
         data-tab="home">
         Home
     </button>
     <button
         class="tab-button flex-1  p-2 text-center font-medium text-gray-600 hover:text-blue-600 hover:bg-gray-50 focus:outline-none"
         data-tab="deposit">
         Deposit
     </button>
     <button
         class="tab-button flex-1 p-2 text-center font-medium text-gray-600 hover:text-blue-600 hover:bg-gray-50 focus:outline-none"
         data-tab="withdraw">
         Withdraw
     </button>
     <button
         class="tab-button flex-1 p-2 text-center font-medium text-gray-600 hover:text-blue-600 hover:bg-gray-50 focus:outline-none"
         data-tab="transfer">
         Transfer
     </button>
     <button
         class="tab-button flex-1 p-2 text-center font-medium text-gray-600 hover:text-blue-600 hover:bg-gray-50 focus:outline-none"
         data-tab="statement">
         Statement
     </button>
     <form action="{{ route('logout') }}" method="post">
         @csrf
         <button
             class="flex-1 p-2 text-center font-medium text-red-600 hover:text-red-700 hover:bg-red-50 focus:outline-none"
             type="submit">
             Logout
         </button>
     </form>
 </div>
