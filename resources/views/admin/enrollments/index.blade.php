@extends('layouts.admin-portal')

@php
    $isAr = session('locale', app()->getLocale()) === 'ar';
@endphp

@section('title', $isAr ? 'إدارة التسجيلات' : 'Enrollments Management')

@section('content')
<div class="portal-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0 fw-bold">
            <i class="fa-solid fa-clipboard-list text-warning me-1"></i>
            {{ $isAr ? 'إدارة التسجيلات' : 'Enrollments Management' }}
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                {{ $isAr ? 'العودة للوحة' : 'Back to Dashboard' }}
            </a>
            <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i>
                {{ $isAr ? 'تسجيل جديد' : 'New Enrollment' }}
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table portal-table text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ $isAr ? 'الطالب' : 'Student' }}</th>
                    <th>{{ $isAr ? 'الدورة التدريبية' : 'Training Course' }}</th>
                    <th>{{ $isAr ? 'تاريخ التسجيل' : 'Enrollment Date' }}</th>
                    <th>{{ $isAr ? 'الحالة' : 'Status' }}</th>
                    <th>{{ $isAr ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $index => $enrollment)
                    <tr>
                        <td>{{ $enrollments->firstItem() ? $enrollments->firstItem() + $index : $index + 1 }}</td>
                        <td class="fw-semibold">{{ $enrollment->student->full_name ?? $enrollment->student->name ?? '-' }}</td>
                        <td>{{ $enrollment->trainingCourse->name ?? '-' }}</td>
                        <td>{{ $enrollment->enrollment_date ? \Carbon\Carbon::parse($enrollment->enrollment_date)->format('Y-m-d') : '-' }}</td>
                        <td>
                            @php
                                $status = $enrollment->status ?? 'pending';
                            @endphp
                            @if($status === 'approved')
                                <span class="badge bg-success">{{ $isAr ? 'مقبول' : 'Approved' }}</span>
                            @elseif($status === 'rejected')
                                <span class="badge bg-danger">{{ $isAr ? 'مرفوض' : 'Rejected' }}</span>
                            @elseif($status === 'cancelled')
                                <span class="badge bg-secondary">{{ $isAr ? 'ملغى' : 'Cancelled' }}</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $isAr ? 'قيد الانتظار' : 'Pending' }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.enrollments.edit', $enrollment->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.enrollments.destroy', $enrollment->id) }}" method="POST" onsubmit="return confirm('{{ $isAr ? 'هل أنت متأكد من الحذف؟' : 'Are you sure?' }}')">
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
                        <td colspan="6" class="py-4 muted-text">{{ $isAr ? 'لا توجد تسجيلات حالياً' : 'No enrollments found' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($enrollments, 'links'))
        <div class="mt-3">
            {{ $enrollments->links() }}
        </div>
    @endif
</div>
@endsection