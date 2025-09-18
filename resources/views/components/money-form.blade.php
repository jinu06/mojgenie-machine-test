  <div id="{{ $type }}-tab" class="tabs hidden">

      <div class="w-full lg:w-1/2 mx-auto">
          <div class="bg-white rounded-lg shadow-lg overflow-hidden">
              <!-- Header -->
              <div class="bg-blue-50 px-6 py-4 border-b border-gray-200">
                  <h2 class="text-xl font-semibold text-gray-600">
                      {{ ucfirst($type) }} Money
                  </h2>
              </div>

              <!-- Card Content -->

              <form action="{{ $route }}" method="post" onsubmit="submitForm(this)">

                  <div class="p-6">
                      <!-- Email Section -->
                      @if ($type == 'transfer')
                          <div class="mb-3">
                              <x-input-label for="email" :value="__('Email')" />
                              <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" />
                          </div>
                      @endif

                      <div>
                          <x-input-label for="{{ $type }}-amount" :value="__('Amount')" />
                          <x-text-input id="{{ $type }}-amount" class="block mt-1 w-full" type="number"
                              name="amount" min="1" />
                      </div>

                      <span class="text-red-600 text-sm error-msg"></span>
                      <div class="text-green-700 text-sm mt-2 hidden" id="success-msg">
                          Transaction completed your Available balance
                          is : INR <span id="balance"></span>
                      </div>

                      <div class="mt-4">
                          <x-primary-button
                              class="w-full text-center flex items-center justify-center !bg-blue-700 !px-10"
                              type="submit">
                              {{ ucfirst($type) }}

                          </x-primary-button>
                      </div>

                  </div>
              </form>
          </div>
      </div>
  </div>
