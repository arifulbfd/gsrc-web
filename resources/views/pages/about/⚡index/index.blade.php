<div>
   {{-- {!! str($this->about()->value)->markdown()->sanitizeHtml() !!} --}}

   <div class="prose dark:prose-invert prose-sm sm:prose lg:prose-md xl:prose-lg mx-auto">
      {!! str($this->about()->value)->sanitizeHtml() !!}
   </div>
   He who is contented is rich. - Laozi
</div>