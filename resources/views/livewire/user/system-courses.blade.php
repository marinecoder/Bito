<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-[18px]">
        <div>
            <div class="text-white text-[1.05rem] font-medium">All Courses</div>
            <div class="text-[#555] text-[.78rem] mt-[2px]">{{ $settings->site_name }} learning library</div>
        </div>
        <a href="{{ route('user.mycourses') }}"
            class="flex items-center gap-[8px] px-[13px] py-[7px] rounded-[20px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.78rem] font-medium hover:border-[#2a2a2a] hover:text-white transition-colors whitespace-nowrap">
            <i class="fa-solid fa-graduation-cap text-[#6e8efb] text-[.75rem]"></i>
            My Courses
        </a>
    </div>

    <x-danger-alert />
    <x-success-alert />

    @if ($courses && count($courses))
        {{-- Course Cards --}}
        <div class="space-y-[9px] mb-[18px]">
            @foreach ($courses as $item)
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden hover:border-[#2a2a2a] transition-colors">
                    <a href="{{ route('user.course.details', ['course' => str_replace(' ', '-', $item->title), 'id' => $item->id]) }}">
                        <img src="{{ $item->image && str_starts_with($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}"
                            class="w-full h-40 object-cover"
                            alt="{{ $item->title }}">
                    </a>
                    <div class="p-[15px]">
                        <a href="{{ route('user.course.details', ['course' => str_replace(' ', '-', $item->title), 'id' => $item->id]) }}"
                           class="text-[.88rem] font-medium text-white hover:text-[#6e8efb] transition-colors line-clamp-2 block mb-[10px]">
                            {{ $item->title }}
                        </a>
                        <div class="flex items-center justify-between text-[.72rem] text-[#555] mb-[12px]">
                            <div class="flex items-center gap-[6px]">
                                <i class="fa-solid fa-book-open"></i>
                                <span>{{ $item->lessons->count() }} {{ $item->lessons->count() === 1 ? 'Lesson' : 'Lessons' }}</span>
                            </div>
                            <div class="flex items-center gap-[6px]">
                                <i class="fa-solid fa-users"></i>
                                <span>{{ $item->users->count() }} enrolled</span>
                            </div>
                        </div>
                        <div class="h-[1px] bg-[#161616] mb-[12px]"></div>
                        <div class="flex items-center justify-between">
                            <div class="font-sora font-bold text-[1.1rem] {{ $item->is_free ? 'text-[#00d47c]' : 'text-white' }}">
                                {{ $item->is_free ? 'Free' : \App\Helpers\CurrencyHelper::formatForUser(intval($item->amount)) }}
                            </div>
                            <a href="{{ route('user.course.details', ['course' => str_replace(' ', '-', $item->title), 'id' => $item->id]) }}"
                                class="px-[13px] py-[6px] rounded-[20px] bg-[rgba(74,108,247,.1)] border border-[rgba(74,108,247,.25)] text-[#6e8efb] text-[.75rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors">
                                Get Course
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Standalone Lessons by Category --}}
        @if (count($categories) > 0)
            <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111] -mx-[18px] mb-[18px]"></div>

            <div class="text-white text-[1.05rem] font-medium mb-[14px]">More Lessons</div>

            @foreach ($categories as $cat)
                <div class="mb-[18px]">
                    <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[2px]">Category</div>
                    <div class="text-white text-[.88rem] font-medium mb-[9px]">{{ $cat->name }}</div>
                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
                        @foreach ($cat->standaloneLessons as $less)
                            <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#0d0d0d] last:border-0 hover:bg-[#161616] transition-colors">
                                <div class="flex items-center gap-[12px]">
                                    <div class="w-10 h-10 rounded-[10px] bg-[rgba(255,69,96,.1)] flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-play text-[#ff4560] text-[.72rem]"></i>
                                    </div>
                                    <div>
                                        <div class="text-[.82rem] font-medium text-white">{{ $less->title }}</div>
                                        <div class="text-[.72rem] text-[#555]">{{ $less->description }}</div>
                                        @if ($less->length)
                                            <div class="text-[.68rem] text-[#444]">{{ $less->length }}</div>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('user.learning', ['lesson' => $less->id]) }}"
                                    class="px-[10px] py-[5px] rounded-[8px] bg-[rgba(74,108,247,.1)] text-[#6e8efb] text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors whitespace-nowrap">
                                    Watch
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    @else
        <div class="text-center py-12 px-5 text-[#444]">
            <i class="fa-solid fa-graduation-cap text-[2rem] block mb-[10px] opacity-20"></i>
            <p class="text-[.84rem]">No courses available yet.</p>
        </div>
    @endif
</div>
