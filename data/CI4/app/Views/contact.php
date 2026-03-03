<div class="flex flex-col">
  <div class="flex h-25 items-center gap-5 font-(Inter) text-[#C4C4C4] ml-10">
    <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
    <p class="hidden lg:flex ">></p>
    <p class="flex text-black font-medium"><a href="<?= base_url('/contact') ?>">Contact us</a></p>
  </div>
  <div class="px-4 pb-10 bg-white flex flex-col gap-6 max-w-5xl">
    <h2 class="text-3xl font-semibold text-left">Contactez-nous</h2>

    <p class="text-lg font-semibold text-left">
      Si vous avez besoin d’un renseignement, n’hésitez pas à nous joindre par ces canaux :
    </p>

    <div>
      <p class="text-neutral-700">Adresse :</p>
      <p class="text-xl font-bold">
        3 rue du Maréchal Joffre,<br>
        44041 Nantes cedex 1
      </p>
    </div>

    <div>
      <p class="text-neutral-700">Adresse mail :</p>
      <p class="text-xl font-bold break-words">
        scol-iutnantes@univ-nantes.fr
      </p>
    </div>

    <div>
      <p class="text-neutral-700">Numéro de téléphone :</p>
      <p class="text-xl font-bold">+33 02 40 60 90</p>
    </div>
  </div>

  <div class="bg-white px-4 py-10">
    <div class="max-w-5xl">
      <h3 class="text-3xl font-semibold mb-4 text-left">Nos horaires</h3>

      <div class="grid grid-cols-2 gap-y-2 text-left">
        <span>Lundi</span><span class="font-bold">8h00 - 19h00</span>
        <span>Mardi</span><span class="font-bold">8h00 - 19h00</span>
        <span>Mercredi</span><span class="font-bold">8h00 - 19h00</span>
        <span>Jeudi</span><span class="font-bold">8h00 - 19h00</span>
        <span>Vendredi</span><span class="font-bold">8h00 - 19h00</span>
        <span>Samedi</span><span class="text-red-500">Fermé</span>
        <span>Dimanche</span><span class="text-red-500">Fermé</span>
      </div>
    </div>
  </div>

  <div class="bg-gray-100 px-4 py-10">
    <div class="max-w-6xl flex flex-col lg:flex-row gap-8 items-start">

      <div class="flex-1">
        <h3 class="text-3xl font-semibold text-left">Siège Social</h3>
        <h4 class="text-2xl font-semibold text-left">
          Institut Universitaire Technologique
        </h4>
        <p class="text-lg mt-2 text-left">
          3 rue du Maréchal Joffre - BP 34103<br>
          44041 Nantes cedex 1<br>
          Tél : 02 40 30 60 90
        </p>
      </div>

      <div class="flex-1">
          <img src="<?= base_url('assets/iut.webp') ?>" alt="IUT Nantes" class="w-full h-auto rounded-lg object-cover">
      </div>

    </div>
  </div>

</div>