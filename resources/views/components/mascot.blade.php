{{-- Fidan: sitenin maskotu. İfadeleri resources/js/features/mascot.js değiştirir; JavaScript olmadan da ilk ifadesiyle görünür. --}}
@props(['state' => 'idle', 'line' => ''])
@php([$eye, $mouth] = ['idle' => ['( o )', "  \\_/  "], 'sad' => ['( o )', ' .---. ']][$state])
<div {{ $attributes->class('fb-terminal') }} data-mascot="{{ $state }}" aria-hidden="true">
    <div class="fb-terminal-bar"><span>fidan@freshblogs: ~</span><svg viewBox="0 0 48 11" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M2 9h8M20 1.5h8v8h-8zM38 1.5l8 8M46 1.5l-8 8"/></svg></div>
    <div class="fb-terminal-screen">
<pre><span data-part="leaf">      ___     ___      
     (   \   /   )     </span>
<span data-part="stem">      `--.\ /.--'      
           |           </span>
     .-----'-----.     
    /             \    
   |  <span data-part="eye-left">{{ $eye }}</span> <span data-part="eye-right">{{ $eye }}</span>  |   
   |    <span data-part="mouth">{{ $mouth }}</span>    |   
    \             /    
     '-----------'     
       _|     |_       </pre>
        <p class="fb-terminal-line"><span data-part="line">{{ $line }}</span></p>
    </div>
</div>
