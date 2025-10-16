<div class="themes">
    <div class="scrollbar">
        <?php $i = 1 ?>
        @while($i < 11)
            <a href="" class="themes__item theme_change @if(auth()->user()->admin_theme == $i) active @endif" data-sa-value="{{$i}}"><img src="{{asset('admin/resources/img/bg/'.$i.'.jpg')}}" alt=""></a>
            <?php $i++; ?>
        @endwhile
    </div>
</div>