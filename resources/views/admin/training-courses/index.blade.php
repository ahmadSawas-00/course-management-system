@extends('layouts.admin-portal')

@php
    $isAr = session('locale', app()->getLocale()) === 'ar';
@endphp

@section('title', $isAr ? 'إدارة الدورات التدريبية' : 'Training Courses Management')

@section('content')
<div class="portal-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0 fw-bold">
            <i class="fa-solid fa-calendar-days text-info me-1"></i>
            {{ $isAr ? 'إدارة الدورات التدريبية' : 'Training Courses Management' }}
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-info btn-sm">
                {{ $isAr ? 'الكورسات' : 'Courses' }}
            </a>
            <a href="{{ route('admin.training-courses.create') }}" class="btn btn-success btn-sm">
                <i class="fa-solid fa-plus"></i>
                {{ $isAr ? 'إضافة دورة جديدة' : 'Add Training Course' }}
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table portal-table text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ $isAr ? 'اسم الدورة' : 'Course Name' }}</th>
                    <th>{{ $isAr ? 'الكورس المرتبط' : 'Base Course' }}</th>
                    <th>{{ $isAr ? 'تاريخ البداية' : 'Start Date' }}</th>
                    <th>{{ $isAr ? 'تاريخ النهاية' : 'End Date' }}</th>
                    <th>{{ $isAr ? 'المقاعد' : 'Seats' }}</th>
                    <th>{{ $isAr ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trainingCourses as $index => $tc)
                    <tr>
                        <td>{{ $trainingCourses->firstItem() ? $trainingCourses->firstItem() + $index : $index + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $tc->name }}</div>
                            @if($tc->description)
                                <small class="muted-text">{{ \Illuminate\Support\Str::limit($tc->description, 45) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info text-dark">{{ $tc->course->name ?? '-' }}</span>
                        </td>
                        <td><span class="badge bg-primary">{{ $tc->start_date }}</span></td>
                        <td><span class="badge bg-danger">{{ $tc->end_date }}</span></td>
                        <td class="fw-bold">{{ $tc->seats }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.training-courses.students', $tc->id) }}" class="btn btn-info btn-sm" title="{{ $isAr ? 'عرض الطلاب' : 'View Students' }}">
                                    <i class="fa-solid fa-users"></i>
                                </a>
                                <a href="{{ route('admin.training-courses.edit', $tc->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.training-courses.destroy', $tc->id) }}" method="POST" onsubmit="return confirm('{{ $isAr ? 'هل أنت متأكد من الحذف؟' : 'Are you sure?' }}')">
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
                        <td colspan="7" class="py-4 muted-text">{{ $isAr ? 'لا توجد دورات تدريبية حالياً' : 'No training courses found' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($trainingCourses, 'links'))
        <div class="mt-3">
            {{ $trainingCourses->links() }}
        </div>
    @endif
</div>
@endsection