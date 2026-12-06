<footer class="w-full mx-auto mt-auto text-white bg-secondary-700">
    <div class="p-4 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <x-footer-navbar />
        <span id="copyright" class="text-sm sm:text-center"/>
    </div>
</footer>

@push('scripts')
  <script>
    const el = document.getElementById('copyright')
    el.textContent = `© ${new Date().getFullYear()} Didcot All Saints' Youth & Community Hall`
  </script>
@endpush
