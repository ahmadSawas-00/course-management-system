@extends('layouts.admin-portal')

@php
    $isAr = session('locale', app()->getLocale()) === 'ar';
@endphp

@section('title', $isAr ? 'إدارة الكورسات' : 'Courses Management')

@section('content')
<div class="portal-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0 fw-bold">
            <i class="fa-solid fa-book text-primary me-1"></i>
            {{ $isAr ? 'إدارة الكورسات' : 'Courses Management' }}
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                {{ $isAr ? 'العودة للوحة' : 'Back to Dashboard' }}
            </a>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i>
                {{ $isAr ? 'إضافة كورس جديد' : 'Add Course' }}
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table portal-table text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ $isAr ? 'اسم الكورس' : 'Course Name' }}</th>
                    <th>{{ $isAr ? 'الوصف' : 'Description' }}</th>
                    <th>{{ $isAr ? 'المنهج (PDF)' : 'Syllabus' }}</th>
                    <th>{{ $isAr ? 'الساعات' : 'Hours' }}</th>
                    <th>{{ $isAr ? 'الحالة' : 'Status' }}</th>
                    <th>{{ $isAr ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $index => $course)
                    <tr>
                        <td>{{ method_exists($courses, 'firstItem') && $courses->firstItem() ? $courses->firstItem() + $index : $index + 1 }}</td>
                        <td class="fw-semibold">{{ $course->name }}</td>
                        <td class="muted-text">{{ \Illuminate\Support\Str::limit($course->description, 50) }}</td>
                        <td>
                            @if($course->syllabus_path)
                                <a href="{{ asset('storage/' . $course->syllabus_path) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="fa-solid fa-file-pdf"></i> PDF
                                </a>
                            @else
                                <span class="muted-text">{{ $isAr ? 'غير مرفوع' : 'None' }}</span>
                            @endif
                        </td>
                        <td>{{ $course->hours ?? '-' }}</td>
                        <td>
                            @if(($course->status ?? 'active') === 'active')
                                <span class="badge bg-success">{{ $isAr ? 'فعال' : 'Active' }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $isAr ? 'غير فعال' : 'Inactive' }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('{{ $isAr ? 'هل أنت متأكد من الحذف؟' : 'Are you sure?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 muted-text">{{ $isAr ? 'لا توجد كورسات حالياً' : 'No courses found' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($courses, 'links'))
        <div class="mt-3">
            {{ $courses->links() }}
        </div>
    @endif
</div>
@endsection