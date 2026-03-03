<div class="flex flex-col w-11/12 h-11/12 m-auto bg-white rounded-3xl">
    <div class="flex p-5 lg:pl-20 lg:pr-20 pb-20 flex-col gap-8">
        <h1 class="flex text-3xl font-medium">Votre avis :</h1>
        <div class="flex ">
            <form action="/review/<?= $product->slug ?>" method="post" class="flex w-[100%]">
                <?= csrf_field() ?>

                <textarea class="h-35 w-full rounded-3xl border border-gray-300 p-5
                                focus:border-blue-500 focus:outline-none resize-none" id="message" name="message"
                    placeholder="Leave Comment..." minlength="20" required></textarea>

                <div class="flex gap-5 w-[100%] justify-end">
                    <div class="flex items-center space-x-1">
                        <span class="star text-gray-300 cursor-pointer text-2xl" data-value="1">★</span>
                        <span class="star text-gray-300 cursor-pointer text-2xl" data-value="2">★</span>
                        <span class="star text-gray-300 cursor-pointer text-2xl" data-value="3">★</span>
                        <span class="star text-gray-300 cursor-pointer text-2xl" data-value="4">★</span>
                        <span class="star text-gray-300 cursor-pointer text-2xl" data-value="5">★</span>
                    </div>

                    <input type="hidden" id="rating" name="rating" value="0" min="1" max="5" required>

                    <input class="bg-(--primary) text-white cursor-pointer p-2 rounded-md transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110" type="submit" value="Send">
                </div>
            </form>
        </div>
    </div>
</div>